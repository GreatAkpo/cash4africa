<?php
namespace App\Http\Controllers;
use App\Helpers\C4A;
use App\Models\LedgerAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class SendController extends Controller {
    public function index() {
        $wallet   = Auth::user()->customer?->wallet;
        $balances = $wallet ? $wallet->balances()->get() : collect();
        return view('send', compact('wallet','balances'));
    }
    public function transfer(Request $request) {
        $wallet   = Auth::user()->customer?->wallet;
        if (!$wallet) return response()->json(['ok'=>false,'msg'=>'No wallet found.']);

        $currency = strtoupper(preg_replace('/[^A-Z]/','',$request->input('currency','NGN')));
        $amount   = round((float)$request->input('amount',0),4);
        if ($amount<=0) return response()->json(['ok'=>false,'msg'=>'Invalid amount.']);

        DB::beginTransaction();
        try {
            $bal = DB::selectOne(
                'SELECT available_balance FROM wallet_balances WHERE wallet_id=? AND currency=? FOR UPDATE',
                [$wallet->id,$currency]
            );
            if (!$bal || (float)$bal->available_balance < $amount) {
                DB::rollBack();
                return response()->json(['ok'=>false,'msg'=>'Insufficient balance.']);
            }
            DB::update('UPDATE wallet_balances SET available_balance=available_balance-?, ledger_balance=ledger_balance-? WHERE wallet_id=? AND currency=?',
                [$amount,$amount,$wallet->id,$currency]);

            $ref = C4A::genRef('C4A-TXN');
            DB::insert('INSERT INTO ledger_transactions (transaction_reference,business_type,status,created_at,posted_at) VALUES (?,\'wallet_transfer\',\'posted\',NOW(),NOW())',[$ref]);
            $ltid = DB::getPdo()->lastInsertId();

            $la = LedgerAccount::firstOrCreate(
                ['wallet_id'=>$wallet->id,'currency'=>$currency],
                ['code'=>'C4A-LA-'.$wallet->id.'-'.$currency,'account_type'=>'asset']
            );
            DB::insert('INSERT INTO ledger_entries (ledger_transaction_id,ledger_account_id,direction,amount,currency) VALUES (?,?,\'debit\',?,?)',
                [$ltid,$la->id,$amount,$currency]);

            DB::commit();
            $newBal = (float)$bal->available_balance - $amount;
            return response()->json(['ok'=>true,'ref'=>$ref,'balance'=>$newBal]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['ok'=>false,'msg'=>'Transfer failed. Please try again.']);
        }
    }
}
