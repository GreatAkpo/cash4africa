<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class ShopController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('shop', compact('customer'));
    }
}
