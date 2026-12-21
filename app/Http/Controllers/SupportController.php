<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class SupportController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('support', compact('customer'));
    }
}
