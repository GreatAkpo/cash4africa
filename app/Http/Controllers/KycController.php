<?php
namespace App\Http\Controllers;
use App\Helpers\C4A;
use App\Models\{User, Customer, IdType, KycCase, KycDocument, KycLog, Wallet, WalletBalance};
use App\Services\KazangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KycController extends Controller {

    // ── Show KYC form ─────────────────────────────────────────────────────────

    public function show() {
        $customer = $this->resolveCustomer();
        if (!$customer) return redirect('/signup');

        // Authenticated user already approved → go to dashboard
        if (Auth::check() && method_exists($customer, 'isApproved') && $customer->isApproved()) {
            return redirect('/dashboard');
        }

        $institutions = [];
        $kazangError  = false;
        if ($customer->country_code === 'ZM') {
            $kazang = new KazangService();
            $uuid   = $kazang->auth();
            if ($uuid) {
                $institutions = $kazang->getNfsInstitutions($uuid);
            } else {
                $kazangError = true;
            }
        }
        $idTypes = IdType::where('is_active', true)->orderBy('name')->get();
        return view('kyc.index', compact('customer', 'institutions', 'kazangError', 'idTypes'));
    }

    // ── Process KYC submission ────────────────────────────────────────────────

    public function process(Request $request) {
        $isNewUser = !Auth::check();
        $customer  = $this->resolveCustomer();
        if (!$customer) return redirect('/signup');

        $isZm = $customer->country_code === 'ZM';

        $kycLogData = ['country_code' => $customer->country_code ?? null];

        // ── Validation ───────────────────────────────────────────
        $rules = [
            'date_of_birth'   => 'required|date',
            'id_type'         => 'required|string',
            'id_number'       => 'required|string|max:60',
            'occupation'      => 'required|string|max:120',
            'source_of_funds' => 'required|string',
            'government_id'   => 'required|file|mimes:jpg,jpeg,png|max:5120',
            'proof_address'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'selfie_data'     => 'required|string',
        ];
        if ($isZm) {
            $rules['nfs_institution'] = 'required|integer';
            $rules['nfs_reference']   = 'required|string|max:30';
        }
        $request->validate($rules);

        // ── NFS / Zamtel name match (Zambia only) ────────────────
        if ($isZm) {
            $productId = (int) $request->input('nfs_institution');
            $reference = $request->input('nfs_reference');
            $isZamtel  = ($productId === 1665);

            $kycLogData['nfs_reference']  = $reference;
            $kycLogData['kazang_request'] = ['product_id' => $productId, 'reference' => $reference, 'type' => $isZamtel ? 'zamtel' : 'nfs'];

            $kazang = new KazangService();
            $uuid   = $kazang->auth();
            if (!$uuid) {
                $kycLogData['outcome'] = 'kazang_auth_failed';
                try { KycLog::create($kycLogData); } catch (\Throwable $e) { Log::error('KycLog save failed', ['err' => $e->getMessage()]); }
                return back()->withErrors(['nfs_institution' =>
                    'Identity verification service is temporarily unavailable. Please try again shortly.']);
            }

            // Uniqueness check — reject if already registered
            $alreadyUsed = \App\Models\Customer::where('nfs_reference', $reference)->exists();
            if ($alreadyUsed) {
                $kycLogData['outcome'] = 'already_registered';
                try { KycLog::create($kycLogData); } catch (\Throwable $e) { Log::error('KycLog save failed', ['err' => $e->getMessage()]); }
                return back()->withErrors(['nfs_reference' =>
                    'This mobile/account number is already registered to another wallet.']);
            }

            if ($isZamtel) {
                $resp = $kazang->zamtelStep1($uuid, $reference);
                $kycLogData['kazang_response'] = $resp ?: [];
                if (empty($resp) || ($resp['response_code'] ?? '1') !== '0') {
                    $kycLogData['outcome'] = 'nfs_failed';
                    try { KycLog::create($kycLogData); } catch (\Throwable $e) { Log::error('KycLog save failed', ['err' => $e->getMessage()]); }
                    $msg = !empty($resp['response_message']) ? preg_replace('/\s+/', ' ', $resp['response_message']) : 'Failed to verify Mobile/Account Number.';
                    return back()->withErrors(['nfs_reference' => $msg]);
                }
                $nfsName = $kazang->extractZamtelName($resp);
            } else {
                $resp = $kazang->nfsCashInStep1($uuid, $productId, $reference);
                $kycLogData['kazang_response'] = $resp ?: [];
                if (empty($resp) || ($resp['response_code'] ?? '1') !== '0') {
                    $kycLogData['outcome'] = 'nfs_failed';
                    try { KycLog::create($kycLogData); } catch (\Throwable $e) { Log::error('KycLog save failed', ['err' => $e->getMessage()]); }
                    $msg = !empty($resp['response_message']) ? preg_replace('/\s+/', ' ', $resp['response_message']) : 'Failed to verify Mobile/Account Number.';
                    return back()->withErrors(['nfs_reference' => $msg]);
                }
                $nfsName = $kazang->extractNfsName($resp);
            }

            if (!$nfsName) {
                $kycLogData['outcome'] = 'nfs_name_missing';
                try { KycLog::create($kycLogData); } catch (\Throwable $e) { Log::error('KycLog save failed', ['err' => $e->getMessage()]); }
                return back()->withErrors(['nfs_reference' =>
                    'Could not retrieve account holder name from institution. Please check the account number.']);
            }

            $signupName = trim($customer->first_name . ' ' . $customer->last_name);
            $kycLogData['nfs_name']    = $nfsName;
            $kycLogData['signup_name'] = $signupName;
            $kycLogData['name_matched'] = true;

            Log::info('KYC NFS verification', [
                'product_id'    => $productId,
                'nfs_reference' => $reference,
                'nfs_name'      => $nfsName,
                'signup_name'   => $signupName,
            ]);

            if (!$kazang->nameMatches($signupName, $nfsName)) {
                $kycLogData['name_matched'] = false;
                $kycLogData['outcome']      = 'name_mismatch';
                try { KycLog::create($kycLogData); } catch (\Throwable $e) {}
                return back()->withErrors(['nfs_reference' =>
                    'Name on your account does not match your registered name. Please ensure your first and last name match exactly as registered with your institution.']);
            }
        }

        // ── Selfie frame 1 (primary) ─────────────────────────────
        $selfieData = $request->input('selfie_data');
        $selfiePath = null;
        $selfieB64  = null;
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
                $selfieB64  = $selfieData;
                Log::info('KYC selfie saved', ['selfie_path' => $selfiePath]);
                $kycLogData['selfie_path'] = $selfiePath;
            }
        }
        if (!$selfiePath) {
            return back()->withErrors(['selfie_data' => 'Selfie could not be processed. Please retake.']);
        }

        // ── Selfie frames 2 & 3 (liveness) ──────────────────────
        $selfie2B64 = null;
        $selfie3B64 = null;
        foreach ([2 => 'selfie_data_2', 3 => 'selfie_data_3'] as $n => $key) {
            $raw = $request->input($key);
            if ($raw && preg_match('#^data:image/(jpeg|jpg|png|webp);base64,#i', $raw)) {
                $bin = base64_decode(substr($raw, strpos($raw, ',') + 1), true);
                if ($bin && strlen($bin) <= 8 * 1024 * 1024) {
                    if ($n === 2) $selfie2B64 = $raw;
                    else          $selfie3B64 = $raw;
                }
            }
        }

        // ── Government ID ────────────────────────────────────────
        $govIdFile = $request->file('government_id');
        $govIdPath = $govIdFile->store('uploads/kyc/docs', 'public');
        Log::info('KYC govt ID saved', ['gov_id_path' => $govIdPath]);
        $kycLogData['gov_id_path'] = $govIdPath;
        $govIdB64  = null;
        if (in_array(strtolower($govIdFile->getClientOriginalExtension()), ['jpg', 'jpeg', 'png'])) {
            $govIdBytes = file_get_contents(storage_path('app/public/' . $govIdPath));
            $govIdB64   = 'data:image/' . strtolower($govIdFile->getClientOriginalExtension()) . ';base64,' . base64_encode($govIdBytes);
        }

        // ── Face match (selfie vs govt ID) ───────────────────────
        if ($govIdB64 && $selfieB64) {
            try {
                $faceResp = Http::timeout(30)->post(config('services.face.url') . '/api/compare', [
                    'org_id' => config('services.face.org_id'),
                    'api_key' => config('services.face.key'),
                    'image1' => $govIdB64,
                    'image2' => $selfieB64,
                ]);
                $faceData   = $faceResp->json();
                $matched    = $faceData['matched']    ?? null;
                $similarity = $faceData['similarity'] ?? 'n/a';
                Log::info('KYC face compare result', ['matched' => $matched, 'similarity' => $similarity]);
                $kycLogData['face_matched']    = $matched;
                $kycLogData['face_similarity'] = is_numeric($similarity) ? (float) $similarity : null;
                if (($faceData['detail'] ?? null) === 'No usable face in image1') {
                    $kycLogData['outcome'] = 'gov_id_unreadable';
                    try { KycLog::create($kycLogData); } catch (\Throwable $e) {}
                    return back()->withErrors(['government_id' =>
                        'No clear face was found in your ID image. Trying the same image again will not work. Please upload a clearer image where the face on the ID can be seen.']);
                }
                if ($matched !== true) {
                    $kycLogData['outcome'] = 'face_failed';
                    try { KycLog::create($kycLogData); } catch (\Throwable $e) {}
                    return back()->withErrors(['selfie_data' =>
                        'We could not verify your face against your ID. Please retake your selfie or use a clearer ID image.']);
                }
            } catch (\Throwable $e) {
                Log::error('Face compare exception', ['error' => $e->getMessage()]);
                return back()->withErrors(['selfie_data' =>
                    'Identity verification is temporarily unavailable. Please try again shortly.']);
            }
        } else {
            return back()->withErrors(['government_id' =>
                'Could not read your ID image. Please upload a clear JPG or PNG.']);
        }

        // ── Proof of address ─────────────────────────────────────
        $poaPath = $request->file('proof_address')->store('uploads/kyc/docs', 'public');

        // ── Persist — branch on new vs existing user ─────────────
        $reason = $isZm ? 'NFS name match passed' : 'Prototype auto-approved';

        if ($isNewUser) {
            $sd   = session('kyc_draft.signup_data');
            $cc   = C4A::countryCode($sd['country']);
            $acct = $sd['account_type'] === 'Business / Merchant' ? 'business' : 'personal';
            $newUser   = null;
            $newWallet = null;

            try {
                DB::transaction(function () use (
                    $sd, $cc, $acct, $reason, $selfiePath, $govIdPath, $poaPath, &$newUser, &$newWallet
                ) {
                    $newUser = User::create([
                        'email'         => strtolower($sd['email']),
                        'password_hash' => $sd['password_hash'],
                        'status'        => 'active',
                    ]);

                    $cref     = 'C4A-' . $cc . '-' . strtoupper(bin2hex(random_bytes(4)));
                    $customer = Customer::create([
                        'user_id'             => $newUser->id,
                        'customer_reference'  => $cref,
                        'first_name'          => $sd['first_name'],
                        'last_name'           => $sd['last_name'],
                        'email'               => strtolower($sd['email']),
                        'phone'               => $sd['mobile'],
                        'country_code'        => $cc,
                        'residential_address' => $sd['residential_address'],
                        'account_type'        => $acct,
                        'nfs_reference'       => request()->input('nfs_reference') ?: null,
                        'registration_status' => 'approved',
                    ]);

                    $countryRecord = DB::table('countries')->where('iso2', $cc)->first();
                    $currency      = $countryRecord?->currency ?? 'ZMW';
                    $wref          = 'W-' . $cc . '-' . strtoupper(bin2hex(random_bytes(5)));

                    $newWallet = Wallet::create([
                        'customer_id'      => $customer->id,
                        'wallet_reference' => $wref,
                        'base_currency'    => $currency,
                        'status'           => 'active',
                        'issued_at'        => now(),
                    ]);

                    WalletBalance::create([
                        'wallet_id'         => $newWallet->id,
                        'currency'          => $currency,
                        'available_balance' => 0,
                        'pending_balance'   => 0,
                        'ledger_balance'    => 0,
                    ]);

                    $kycCase = KycCase::create([
                        'customer_id'       => $customer->id,
                        'status'            => 'approved',
                        'submitted_at'      => now(),
                        'decided_at'        => now(),
                        'decision_reason'   => $reason,
                        'source_of_funds'   => request()->input('source_of_funds'),
                    ]);

                    foreach (['selfie' => $selfiePath, 'government_id' => $govIdPath, 'proof_address' => $poaPath] as $type => $path) {
                        KycDocument::create([
                            'kyc_id'        => $kycCase->id,
                            'document_type' => $type,
                            'object_key'    => $path,
                            'encrypted'     => 0,
                        ]);
                    }
                });
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), 'Duplicate entry') || str_contains($e->getMessage(), 'unique')) {
                    return redirect('/signup')->withErrors(['email' =>
                        'This email was registered while you were completing KYC. Please sign up again.']);
                }
                Log::error('KYC account creation failed', ['error' => $e->getMessage()]);
                return redirect('/signup')->withErrors(['email' => 'Account setup failed. Please try again.']);
            }

            Auth::login($newUser, false);
            session()->forget('kyc_draft');
            session(['wallet_id' => $newWallet->id]);

        } else {
            // Existing authenticated user re-doing KYC
            $existingCustomer = Auth::user()->customer;
            $existingCustomer->update([
                'registration_status' => 'approved',
                'nfs_reference'       => $request->input('nfs_reference') ?: null,
            ]);

            $kycCase = KycCase::create([
                'customer_id'       => $existingCustomer->id,
                'status'            => 'approved',
                'submitted_at'      => now(),
                'decided_at'        => now(),
                'decision_reason'   => $reason,
                'source_of_funds'   => $request->input('source_of_funds'),
            ]);

            foreach (['selfie' => $selfiePath, 'government_id' => $govIdPath, 'proof_address' => $poaPath] as $type => $path) {
                KycDocument::create([
                    'kyc_id'        => $kycCase->id,
                    'document_type' => $type,
                    'object_key'    => $path,
                    'encrypted'     => 0,
                ]);
            }

            $wallet = Wallet::where('customer_id', $existingCustomer->id)->where('status', 'active')->first();
            session(['wallet_id' => $wallet?->id]);
        }

        $kycLogData['customer_id'] = Auth::user()?->customer?->id;
        $kycLogData['outcome']     = 'success';
        try { KycLog::create($kycLogData); } catch (\Throwable $e) {}

        return redirect('/dashboard')->with('success', 'KYC verified. Your wallet is now active!');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Returns a Customer model (authenticated user) or an ad-hoc object (new signup draft).
     */
    private function resolveCustomer(): ?object {
        if (Auth::check()) {
            return Auth::user()->customer;
        }
        $draft = session('kyc_draft');
        if (!$draft || !isset($draft['signup_data'])) return null;

        $sd = $draft['signup_data'];
        $cc = C4A::countryCode($sd['country']);

        return new class($sd, $cc) {
            public string $country_code;
            public string $first_name;
            public string $last_name;
            public string $registration_status = 'registered';
            public function __construct(array $sd, string $cc) {
                $this->country_code = $cc;
                $this->first_name   = $sd['first_name'];
                $this->last_name    = $sd['last_name'];
            }
            public function isApproved(): bool { return false; }
        };
    }
}
