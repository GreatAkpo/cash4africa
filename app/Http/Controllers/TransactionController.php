<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\{Auth, DB};

class TransactionController extends Controller {
    public function index() {
        $wallet = Auth::user()->customer?->wallet;
        $txns   = [];
        if ($wallet) {
            $txns = DB::select(
                'SELECT lt.transaction_reference AS ref, lt.business_type AS btype,
                        lt.status, le.direction, le.amount, le.currency, lt.created_at
                 FROM ledger_transactions lt
                 JOIN ledger_entries le ON le.ledger_transaction_id=lt.id
                 JOIN ledger_accounts la ON la.id=le.ledger_account_id AND la.wallet_id=?
                 ORDER BY lt.created_at DESC LIMIT 200',
                [$wallet->id]
            );
        }
        return view('transactions.index', compact('txns'));
    }
}
