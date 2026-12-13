<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use App\Models\{User, Customer, Wallet, WalletBalance};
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

        // ── Signup flow — create User + Customer + Wallet atomically ──────────────
        $sd = $pending['signup_data'];
        $cc  = C4A::countryCode($sd['country']);
        $acct = $sd['account_type'] === 'Business / Merchant' ? 'business' : 'personal';

        try {
            DB::transaction(function () use ($sd, $cc, $acct, &$user) {
                $user = User::create([
                    'email'         => strtolower($sd['email']),
                    'password_hash' => $sd['password_hash'],
                    'status'        => 'active',
                ]);

                $cref = 'C4A-'.$cc.'-'.strtoupper(bin2hex(random_bytes(4)));

                $customer = Customer::create([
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

                $countryRecord = DB::table('countries')->where('iso2', $cc)->first();
                $currency = $countryRecord?->currency ?? 'ZMW';
                $wref = 'W-'.$cc.'-'.strtoupper(bin2hex(random_bytes(5)));

                $wallet = Wallet::create([
                    'customer_id'      => $customer->id,
                    'wallet_reference'  => $wref,
                    'base_currency'    => $currency,
                    'status'           => 'active',
                    'issued_at'        => now(),
                ]);

                WalletBalance::create([
                    'wallet_id'         => $wallet->id,
                    'currency'          => $currency,
                    'available_balance' => 0,
                    'pending_balance'   => 0,
                    'ledger_balance'    => 0,
                ]);
            });
        } catch (\Throwable $e) {
            return redirect('/signup')->withErrors(['email' => 'Account setup failed. Please try again.']);
        }

        Auth::login($user, false);
        session()->forget('signup_draft');

        return redirect('/kyc');
    }
}
