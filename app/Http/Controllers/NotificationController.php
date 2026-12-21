<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
class NotificationController extends Controller {
    public function index() {
        $customer = Auth::user()->customer;
        return view('notifications', compact('customer'));
    }
}
