<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller {
    public function index() {
        $customers = DB::select(
            'SELECT c.*,
                    (SELECT COUNT(*) FROM wallets w WHERE w.customer_id=c.id) AS wallet_count
             FROM customers c ORDER BY c.id DESC LIMIT 200'
        );
        return view('admin.customers.index', compact('customers'));
    }
}
