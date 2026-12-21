<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KycAccess {
    public function handle(Request $request, Closure $next) {
        if (Auth::check()) return $next($request);
        $draft = session('kyc_draft');
        if ($draft && isset($draft['signup_data'])) return $next($request);
        return redirect('/signup')->withErrors(['email' => 'Please complete sign-up to continue.']);
    }
}
