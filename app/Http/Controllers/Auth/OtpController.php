<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use App\Models\{User, Customer, Wallet};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

        // ── Login flow ───────────────────────────────────────────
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

        // ── Signup flow — create User + Customer now ─────────────
        $sd = $pending['signup_data'];
        $countryRecord = DB::table('countries')->where('name', $sd['country'])->first();
        $cc       = $countryRecord?->iso2 ?? 'ZM';
        $acct     = $sd['account_type'] === 'Business / Merchant' ? 'business' : 'personal';

        $user = User::create([
            'email'         => strtolower($sd['email']),
            'password_hash' => $sd['password_hash'],
            'status'        => 'active',
        ]);

        $cc   = C4A::countryCode($sd['country']);
        $cref = 'C4A-'.$cc.'-'.strtoupper(bin2hex(random_bytes(4)));

        Customer::create([
            'user_id'              => $user->id,
            'customer_reference'   => $cref,
            'first_name'           => $sd['first_name'],
            'last_name'            => $sd['last_name'],
            'email'                => strtolower($sd['email']),
            'phone'                => $sd['mobile'],
            'country_code'         => $cc,
            'residential_address'  => $sd['residential_address'],
            'account_type'         => $acct,
            'registration_status'  => 'registered',
        ]);

        Auth::login($user, false);
        session()->forget('signup_draft');

        return redirect('/kyc');
    }
}
