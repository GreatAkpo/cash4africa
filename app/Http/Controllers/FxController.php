<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class FxController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('fx', compact('customer'));
    }
}
