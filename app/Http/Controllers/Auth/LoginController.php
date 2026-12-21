<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {
    public function show() {
        return view('auth.login');
    }
    public function store(Request $request) {
        $credentials = [
            'email'    => strtolower(trim($request->input('email',''))),
            'password' => $request->input('password',''),
        ];
        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email'=>'Incorrect email or password.'])->withInput();
        }
        $user     = Auth::user();
        $customer = $user->customer;
        $otp      = C4A::genOtp();
        session([
            'otp_pending' => [
                'mode'               => 'login',
                'user_id'            => $user->id,
                'customer_id'        => $customer?->id,
                'email'              => $user->email,
                'first_name'         => $customer?->first_name ?? '',
                'last_name'          => $customer?->last_name  ?? '',
                'customer_reference' => $customer?->customer_reference ?? '',
                'kyc_status'         => $customer?->registration_status ?? 'registered',
                'is_admin'           => $user->isAdmin(),
                'otp'                => $otp,
                'expires'            => now()->addMinutes(10)->timestamp,
            ]
        ]);
        Auth::logout(); // will re-auth after OTP
        return redirect('/otp?mode=login');
    }
}
