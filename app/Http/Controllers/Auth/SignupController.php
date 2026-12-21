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
        $submitted = strtolower(trim($request->input('email', '')));

        // OTP sent but not yet verified — block changing email mid-flow
        $pendingEmail = session('otp_pending.email');
        if ($pendingEmail && $submitted !== strtolower($pendingEmail)) {
            return back()->withInput()->withErrors([
                'email' => 'A verification code was already sent to ' . $pendingEmail . '. Please verify that email first, or clear your session to start over.'
            ]);
        }

        // OTP already verified — block switching to an unverified email
        $verifiedEmail = session('kyc_draft.signup_data.email');
        if ($verifiedEmail && $submitted !== strtolower($verifiedEmail)) {
            return back()->withInput()->withErrors([
                'email' => $verifiedEmail . ' has already been verified. Please use that address, or clear your session to start over.'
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
