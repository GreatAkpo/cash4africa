<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller {
    public function index() {
        $stats = [
            'customers'    => DB::table('customers')->count(),
            'approved'     => DB::table('customers')->where('registration_status','approved')->count(),
            'wallets'      => DB::table('wallets')->count(),
            'transactions' => DB::table('ledger_transactions')->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }
}
