<?php
namespace App\Http\Controllers;
use App\Models\{Wallet, WalletBalance, LedgerTransaction};
use Illuminate\Support\Facades\{Auth, DB};

class DashboardController extends Controller {
    public function index() {
        $user     = Auth::user();
        $customer = $user->customer;
        if (!$customer || !$customer->isApproved()) {
            return redirect('/kyc');
        }
        $wallet   = $customer->wallet;
        $balances = $wallet ? $wallet->balances()->orderByRaw("FIELD(currency,'NGN','USD','GBP','EUR')")->get() : collect();
        $txns     = [];
        if ($wallet) {
            $txns = DB::select(
                'SELECT lt.transaction_reference AS ref, lt.business_type AS type,
                        lt.status, le.direction, le.amount, le.currency, lt.created_at
                 FROM ledger_transactions lt
                 JOIN ledger_entries le ON le.ledger_transaction_id=lt.id
                 JOIN ledger_accounts la ON la.id=le.ledger_account_id AND la.wallet_id=?
                 ORDER BY lt.created_at DESC LIMIT 5',
                [$wallet->id]
            );
        }
        $hour   = (int)now()->format('H');
        $greet  = $hour<12 ? 'Good morning' : ($hour<17 ? 'Good afternoon' : 'Good evening');
        return view('dashboard', compact('customer','wallet','balances','txns','greet'));
    }
}
