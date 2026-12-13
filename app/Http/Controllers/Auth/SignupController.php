<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use App\Helpers\C4A;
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
            'account_type'        => 'required|string',
            'password'            => ['required','confirmed','min:8','regex:/[A-Z]/','regex:/[0-9]/'],
            'terms'               => 'accepted',
        ]);

        $otp = C4A::genOtp();

        // Store everything in session — User/Customer created after OTP verified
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
                'mode'       => 'signup',
                'email'      => $data['email'],
                'otp'        => $otp,
                'expires'    => now()->addMinutes(60)->timestamp,
                'signup_data'=> [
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

        return redirect('/otp?mode=signup');
    }
}
