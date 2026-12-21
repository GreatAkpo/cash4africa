<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use App\Mail\OtpMail;
use App\Models\OtpRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class SignupController extends Controller {

    public function show() {
        $countries = DB::table('countries')->where('active',1)->orderBy('sort_order')->get();
        $draft     = session('signup_draft', []);
        return view('auth.signup', compact('countries', 'draft'));
    }

    public function store(Request $request) {
        // If OTP was already verified, block changing to a different email
        $verifiedEmail = session('kyc_draft.signup_data.email');
        if ($verifiedEmail && strtolower(trim($request->input('email',''))) !== strtolower($verifiedEmail)) {
            return back()->withInput()->withErrors([
                'email' => 'This email has already been verified. Please use ' . $verifiedEmail . ', or start your registration over.'
            ]);
        }

        $data = $request->validate([
            'first_name'          => 'required|string|max:80',
            'last_name'           => 'required|string|max:80',
            'email'               => 'required|email|unique:users,email',
            'mobile'              => 'required|string|max:40',
            'country'             => 'required|string',
            'residential_address' => 'required|string|max:255',
            'account_type'        => 'required|string',
            'password'            => ['required','confirmed','min:8','regex:/[A-Z]/','regex:/[0-9]/'],
            'terms'               => 'accepted',
        ]);

        $otp = C4A::genOtp();

        // Store OTP in DB
        OtpRequest::where('email', $data['email'])->delete();
        OtpRequest::create([
            'email'      => $data['email'],
            'otp_hash'   => Hash::make($otp),
            'mode'       => 'signup',
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        // Session holds signup data only (no OTP)
        session([
            'signup_draft' => [
                'first_name'          => $data['first_name'],
                'last_name'           => $data['last_name'],
                'email'               => $data['email'],
                'mobile'              => $data['mobile'],
                'country'             => $data['country'],
                'residential_address' => $data['residential_address'],
                'account_type'        => $request->input('account_type',''),
            ],
            'otp_pending' => [
                'mode'        => 'signup',
                'email'       => $data['email'],
                'first_name'  => $data['first_name'],
                'signup_data' => [
                    'first_name'          => $data['first_name'],
                    'last_name'           => $data['last_name'],
                    'email'               => $data['email'],
                    'mobile'              => $data['mobile'],
                    'country'             => $data['country'],
                    'residential_address' => $data['residential_address'],
                    'account_type'        => $request->input('account_type','personal'),
                    'password_hash'       => Hash::make($data['password']),
                ],
            ],
        ]);

        Mail::to($data['email'])->send(new OtpMail($otp, $data['first_name'], 'signup'));

        return redirect('/otp?mode=signup');
    }
}
