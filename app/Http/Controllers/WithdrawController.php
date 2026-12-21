<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class WithdrawController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('withdraw', compact('customer'));
    }
}
