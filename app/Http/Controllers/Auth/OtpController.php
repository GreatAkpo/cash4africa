<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wallet;

class OtpController extends Controller {

    public function show(Request $request) {
        $mode    = $request->query('mode','signup');
        $pending = session('otp_pending');
        $demoOtp = $pending['otp'] ?? null;
        return view('auth.otp', compact('mode','demoOtp'));
    }

    public function verify(Request $request) {
        $submitted = preg_replace('/\D/','',$request->input('code',''));
        $pending   = session('otp_pending');

        if (!$pending) {
            return redirect('/signup')->withErrors(['email'=>'Session lost. Please sign up again.']);
        }
        if (now()->timestamp > $pending['expires']) {
            session()->forget('otp_pending');
            return redirect('/signup')->withErrors(['email'=>'Verification code expired. Please sign up again.']);
        }
        if ($submitted !== $pending['otp']) {
            return back()->withErrors(['code'=>'Incorrect code. Please try again.']);
        }

        session()->forget('otp_pending');

        // ── Login flow ────────────────────────────────────────────────────────────────
        if ($pending['mode'] === 'login') {
            $user = User::find($pending['user_id']);
            if (!$user) {
                return redirect('/login')->withErrors(['email'=>'Account not found.']);
            }
            Auth::login($user, false);
            $wallet = Wallet::where('customer_id', $pending['customer_id'])
                ->where('status','active')->first();
            session(['wallet_id' => $wallet?->id]);
            $ks = $pending['kyc_status'] ?? 'registered';
            return redirect($ks === 'approved' ? '/dashboard' : '/kyc');
        }

        // ── Signup flow — store draft in session, create account only after KYC ──
        session(['kyc_draft' => [
            'signup_data' => $pending['signup_data'],
            'verified_at' => now()->timestamp,
        ]]);

        return redirect('/kyc');
    }
}
