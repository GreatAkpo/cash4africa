<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
use App\Models\{User,Customer};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SignupController extends Controller {
    public function show() {
        return view('auth.signup');
    }
    public function store(Request $request) {
        $data = $request->validate([
            'first_name'          => 'required|string|max:80',
            'last_name'           => 'required|string|max:80',
            'email'               => 'required|email|unique:users,email',
            'mobile'              => 'required|string|max:40',
            'country'             => 'required|string',
            'national_id'         => 'required|string|max:100',
            'tpin'                => 'required|string|max:100',
            'residential_address' => 'required|string|max:255',
            'password'            => 'required|min:8',
            'terms'               => 'accepted',
        ]);
        $acct = $request->input('account_type') === 'Business / Merchant' ? 'business' : 'personal';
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
            'national_id'          => $data['national_id'],
            'tpin'                 => $data['tpin'],
            'residential_address'  => $data['residential_address'],
            'account_type'         => $acct,
            'registration_status'  => 'registered',
        ]);
        $otp = C4A::genOtp();
        session([
            'otp_pending' => [
                'mode'               => 'signup',
                'user_id'            => $user->id,
                'customer_id'        => $customer->id,
                'email'              => $user->email,
                'first_name'         => $customer->first_name,
                'last_name'          => $customer->last_name,
                'currency'           => $request->input('currency','NGN'),
                'customer_reference' => $cref,
                'otp'                => $otp,
                'expires'            => now()->addMinutes(10)->timestamp,
            ]
        ]);
        return redirect('/otp?mode=signup');
    }
}
