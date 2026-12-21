<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class BeneficiaryController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('beneficiaries', compact('customer'));
    }
}
