<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class ReceiveController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('receive', compact('customer'));
    }
}
