<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use App\Models\{User,Customer};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SignupController extends Controller {
    public function show() {
        $countries = DB::table('countries')->where('active',1)->orderBy('sort_order')->get();
        $draft = session('signup_draft', []);
        return view('auth.signup', compact('countries', 'draft'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'first_name'          => 'required|string|max:80',
            'last_name'           => 'required|string|max:80',
            'email'               => 'required|email|unique:users,email',
            'mobile'              => 'required|string|max:40',
            'country'             => 'required|string',
            'residential_address' => 'required|string|max:255',
            'password'            => 'required|min:8|confirmed',
            'account_type'        => 'required|string',
            'terms'               => 'accepted',
        ]);
        $acct = $request->input('account_type') === 'Business / Merchant' ? 'business' : 'personal';
        $countryRecord = DB::table('countries')->where('name', $data['country'])->first();
        $currency = $countryRecord?->currency_code ?? 'ZMW';
        $cc       = $countryRecord?->iso2 ?? 'ZM';

        $user = User::create([
            'email'         => strtolower($data['email']),
            'password_hash' => Hash::make($data['password']),
            'status'        => 'active',
        ]);
        $cc   = C4A::countryCode($data['country']);
        $cref = 'C4A-'.$cc.'-'.strtoupper(bin2hex(random_bytes(4)));
        $customer = Customer::create([
            'user_id'              => $user->id,
            'customer_reference'   => $cref,
            'first_name'           => $data['first_name'],
            'last_name'            => $data['last_name'],
            'email'                => strtolower($data['email']),
            'phone'                => $data['mobile'],
            'country_code'         => $cc,
            'residential_address'  => $data['residential_address'],
            'account_type'         => $acct,
            'registration_status'  => 'registered',
        ]);
        $otp = C4A::genOtp();
        session(['signup_draft' => [
            'first_name'          => $data['first_name'],
            'last_name'           => $data['last_name'],
            'email'               => $data['email'],
            'mobile'              => $data['mobile'],
            'country'             => $data['country'],
            'residential_address' => $data['residential_address'],
            'account_type'        => $request->input('account_type',''),
        ]]);
        session([
            'otp_pending' => [
                'mode'               => 'signup',
                'user_id'            => $user->id,
                'customer_id'        => $customer->id,
                'email'              => $user->email,
                'first_name'         => $customer->first_name,
                'last_name'          => $customer->last_name,
                'currency'           => $request->input('currency','ZMW'),
                'customer_reference' => $cref,
                'otp'                => $otp,
                'expires'            => now()->addMinutes(10)->timestamp,
            ]
        ]);
        return redirect('/otp?mode=signup');
    }
}
