<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class FundController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('fund', compact('customer'));
    }
}
