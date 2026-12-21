<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use App\Mail\OtpMail;
use App\Models\OtpRequest;
use App\Models\Wallet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpController extends Controller {

    public function show(Request $request) {
        $mode    = $request->query('mode','signup');
        $pending = session('otp_pending');
        $email   = $pending['email'] ?? null;
        $demoOtp = null; // no longer shown — email is the channel

        // Pass remaining seconds so the JS timer starts accurately
        $otpRecord   = $email ? OtpRequest::where('email',$email)->first() : null;
        $expiresInMs = $otpRecord ? max(0, now()->diffInSeconds($otpRecord->expires_at, false) * 1000) : 600000;

        return view('auth.otp', compact('mode','email','demoOtp','expiresInMs'));
    }

    public function verify(Request $request) {
        $submitted = preg_replace('/\D/','',$request->input('code',''));
        $pending   = session('otp_pending');

        if (!$pending) {
            return redirect('/signup')->withErrors(['email'=>'Session lost. Please sign up again.']);
        }

        $email     = $pending['email'] ?? null;
        $otpRecord = OtpRequest::where('email',$email)->first();

        if (!$otpRecord) {
            return redirect('/signup')->withErrors(['email'=>'No verification code found. Please request a new one.']);
        }
        if ($otpRecord->isExpired()) {
            $otpRecord->delete();
            return back()->withErrors(['code'=>'Your code has expired. Please request a new one.']);
        }
        if ($otpRecord->isLocked()) {
            return back()->withErrors(['code'=>'Too many incorrect attempts. Please request a new code.']);
        }
        if (!Hash::check($submitted, $otpRecord->otp_hash)) {
            $otpRecord->increment('attempts');
            $remaining = 3 - $otpRecord->fresh()->attempts;
            return back()->withErrors(['code'=>"Incorrect code. {$remaining} attempt(s) remaining."]);
        }

        // Valid — delete the OTP record
        $otpRecord->delete();
        session()->forget('otp_pending');

        // ── Login flow ─────────────────────────────────────────────────────────
        if ($pending['mode'] === 'login') {
            $user = User::find($pending['user_id']);
            if (!$user) {
                return redirect('/login')->withErrors(['email'=>'Account not found.']);
            }
            Auth::login($user, false);
            $wallet = Wallet::where('customer_id',$pending['customer_id'])->where('status','active')->first();
            session(['wallet_id' => $wallet?->id]);
            $ks = $pending['kyc_status'] ?? 'registered';
            return redirect($ks === 'approved' ? '/dashboard' : '/kyc');
        }

        // ── Signup flow ────────────────────────────────────────────────────────
        session(['kyc_draft' => [
            'signup_data' => $pending['signup_data'],
            'verified_at' => now()->timestamp,
        ]]);
        return redirect('/kyc');
    }

    public function resend(Request $request) {
        $pending = session('otp_pending');
        if (!$pending) {
            return response()->json(['ok'=>false,'msg'=>'Session lost. Please start again.']);
        }

        $email     = $pending['email'] ?? null;
        $firstName = $pending['first_name'] ?? 'User';
        $mode      = $pending['mode'] ?? 'signup';

        $otp = C4A::genOtp();

        OtpRequest::where('email',$email)->delete();
        OtpRequest::create([
            'email'      => $email,
            'otp_hash'   => Hash::make($otp),
            'mode'       => $mode,
            'attempts'   => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($email)->send(new OtpMail($otp, $firstName, $mode));

        return response()->json(['ok'=>true,'expiresInMs'=>600000]);
    }
}
