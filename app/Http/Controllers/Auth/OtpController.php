<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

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
            return back()->withErrors(['code'=>'Session expired. Please go back and try again.']);
        }
        if (now()->timestamp > $pending['expires']) {
            session()->forget('otp_pending');
            return back()->withErrors(['code'=>'Code expired. Please request a new one.']);
        }
        if ($submitted !== $pending['otp']) {
            return back()->withErrors(['code'=>'Incorrect code. Please try again.']);
        }
        // Valid – log in
        $user = User::find($pending['user_id']);
        if (!$user) {
            return back()->withErrors(['code'=>'User not found.']);
        }
        Auth::login($user, (bool)$request->input('trust_device',false));
        session()->forget('otp_pending');

        // For login, redirect based on kyc status
        if ($pending['mode']==='login') {
            $wallet = Wallet::where('customer_id',$pending['customer_id'])->where('status','active')->first();
            session(['wallet_id' => $wallet?->id]);
            $ks = $pending['kyc_status'] ?? 'registered';
            return redirect($ks === 'approved' ? '/dashboard' : '/kyc');
        }
        // For signup, go to KYC
        return redirect('/kyc');
    }
}
