<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller {
    public function index() {
        $wallet   = Auth::user()->customer?->wallet;
        $balances = $wallet ? $wallet->balances()->orderByRaw("FIELD(currency,'NGN','USD','GBP','EUR')")->get() : collect();
        $customer = Auth::user()->customer;
        return view('wallet.index', compact('wallet','balances','customer'));
    }
}
