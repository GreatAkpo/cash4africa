<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class PaymentController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('payments', compact('customer'));
    }
}
