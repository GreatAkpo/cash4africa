<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class OrderController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('orders', compact('customer'));
    }
}
