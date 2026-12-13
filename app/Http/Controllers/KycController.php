<?php
namespace App\Http\Controllers;
use App\Helpers\C4A;
use App\Models\{Customer, KycCase, KycDocument, Wallet};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KycController extends Controller {

    public function show() {
        $customer = Auth::user()->customer;
        if ($customer && $customer->isApproved()) {
            return redirect('/dashboard');
        }
        return view('kyc.index', compact('customer'));
    }

    public function process(Request $request) {
        $request->validate([
            'first_name'      => 'required|string|max:80',
            'last_name'       => 'required|string|max:80',
            'date_of_birth'   => 'required|date',
            'nationality'     => 'required|string',
            'id_type'         => 'required|string',
            'id_number'       => 'required|string|max:60',
            'address'         => 'required|string|max:255',
            'occupation'      => 'required|string|max:120',
            'source_of_funds' => 'required|string',
            'wallet_purpose'  => 'required|string',
            'government_id'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'proof_address'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'selfie_data'     => 'required|string',
        ]);

        $user     = Auth::user();
        $customer = $user->customer;

        // ── Selfie ──────────────────────────────────────────────
        $selfieData = $request->input('selfie_data');
        $selfiePath = null;
        if (preg_match('#^data:image/(jpeg|jpg|png|webp);base64,#i', $selfieData, $m)) {
            $encoded = substr($selfieData, strpos($selfieData, ',') + 1);
            $binary  = base64_decode($encoded, true);
            if ($binary && strlen($binary) <= 8 * 1024 * 1024) {
                $dir = storage_path('app/public/uploads/kyc/selfies');
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $ext  = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
                $file = 'selfie_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                file_put_contents($dir . '/' . $file, $binary, LOCK_EX);
                $selfiePath = 'uploads/kyc/selfies/' . $file;
            }
        }
        if (!$selfiePath) {
            return back()->withErrors(['selfie_data' => 'Selfie could not be processed. Please retake.']);
        }

        // ── Government ID ────────────────────────────────────────
        $govId     = $request->file('government_id');
        $govIdPath = $govId->store('uploads/kyc/docs', 'public');

        // ── Proof of address ────────────────────────────────────
        $poa     = $request->file('proof_address');
        $poaPath = $poa->store('uploads/kyc/docs', 'public');

        // ── Update customer ──────────────────────────────────────
        $customer->update([
            'first_name'          => $request->input('first_name'),
            'last_name'           => $request->input('last_name'),
            'residential_address' => $request->input('address'),
            'registration_status' => 'approved',
        ]);

        // ── KYC case ─────────────────────────────────────────────
        $kycCase = KycCase::create([
            'customer_id'       => $customer->id,
            'status'            => 'approved',
            'submitted_at'      => now(),
            'decided_at'        => now(),
            'decision_reason'   => 'Prototype auto-approved',
            'source_of_funds'   => $request->input('source_of_funds'),
            'purpose_of_wallet' => $request->input('wallet_purpose'),
        ]);

        // ── KYC documents ────────────────────────────────────────
        $docs = [
            'selfie'     => $selfiePath,
            'government_id' => $govIdPath,
            'proof_address' => $poaPath,
        ];
        foreach ($docs as $type => $path) {
            KycDocument::create([
                'kyc_id'        => $kycCase->id,
                'document_type' => $type,
                'object_key'    => $path,
                'encrypted'     => 0,
            ]);
        }

        // ── Wallets ──────────────────────────────────────────────
        $countryRecord = DB::table('countries')
            ->where('iso2', $customer->country_code)
            ->first();
        $currency = $countryRecord?->currency_code ?? 'ZMW';

        $wData  = C4A::createWallets($customer->id, $currency);
        $wallet = Wallet::find($wData['wallet_id']);
        session(['wallet_id' => $wallet->id]);

        return redirect('/dashboard')->with('success', 'Your wallet is now active!');
    }
}
