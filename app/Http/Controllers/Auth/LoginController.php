<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use App\Mail\OtpMail;
use App\Models\OtpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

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

        // Store in DB (delete any existing OTP for this email first)
        OtpRequest::where('email', $user->email)->delete();
        OtpRequest::create([
            'email'      => $user->email,
            'otp_hash'   => Hash::make($otp),
            'mode'       => 'login',
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        // Keep session only for post-OTP redirect data (no OTP stored here)
        session([
            'otp_pending' => [
                'mode'               => 'login',
                'user_id'            => $user->id,
                'customer_id'        => $customer?->id,
                'email'              => $user->email,
                'first_name'         => $customer?->first_name ?? '',
                'kyc_status'         => $customer?->registration_status ?? 'registered',
                'is_admin'           => $user->isAdmin(),
            ]
        ]);

        Auth::logout(); // re-auth after OTP

        Mail::to($user->email)->send(new OtpMail($otp, $customer?->first_name ?? 'User', 'login'));

        return redirect('/otp?mode=login');
    }
}
