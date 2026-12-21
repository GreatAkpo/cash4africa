<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class DisputeController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('disputes', compact('customer'));
    }
}
