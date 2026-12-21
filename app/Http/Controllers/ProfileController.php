<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class ProfileController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('profile', compact('customer'));
    }
}
