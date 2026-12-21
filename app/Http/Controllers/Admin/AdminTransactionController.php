<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminTransactionController extends Controller {
    public function index() {
        $transactions = DB::select(
            'SELECT lt.*,
                    le.amount, le.currency, le.direction,
                    (SELECT la2.wallet_id FROM ledger_entries le2
                     JOIN ledger_accounts la2 ON la2.id=le2.ledger_account_id
                     WHERE le2.ledger_transaction_id=lt.id LIMIT 1) AS wallet_id
             FROM ledger_transactions lt
             JOIN ledger_entries le ON le.ledger_transaction_id=lt.id AND le.direction=\'debit\'
             ORDER BY lt.id DESC LIMIT 200'
        );
        return view('admin.transactions.index', compact('transactions'));
    }
}
