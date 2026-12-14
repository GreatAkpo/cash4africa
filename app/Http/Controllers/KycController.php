<?php
namespace App\Http\Controllers;
use App\Helpers\C4A;
use App\Models\{User, Customer, IdType, KycCase, KycDocument, Wallet, WalletBalance};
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

        // ── Validation ───────────────────────────────────────────
        $rules = [
            'date_of_birth'   => 'required|date',
            'id_type'         => 'required|string',
            'id_number'       => 'required|string|max:60',
            'occupation'      => 'required|string|max:120',
            'source_of_funds' => 'required|string',
            'wallet_purpose'  => 'required|string',
            'government_id'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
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
            $kazang    = new KazangService();
            $uuid      = $kazang->auth();
            if (!$uuid) {
                return back()->withErrors(['nfs_institution' =>
                    'Identity verification service is temporarily unavailable. Please try again shortly.']);
            }

            $productId = (int) $request->input('nfs_institution');
            $reference = $request->input('nfs_reference');
            $isZamtel  = ($productId === 1665);

            if ($isZamtel) {
                $resp = $kazang->zamtelStep1($uuid, $reference);
                if (empty($resp) || ($resp['response_code'] ?? '1') !== '0') {
                    $msg = $resp['response_message'] ?? 'Zamtel account not found. Please check the mobile number.';
                    return back()->withErrors(['nfs_reference' => $msg]);
                }
                $nfsName = $kazang->extractZamtelName($resp);
            } else {
                $resp = $kazang->nfsCashInStep1($uuid, $productId, $reference);
                if (empty($resp) || ($resp['response_code'] ?? '1') !== '0') {
                    $msg = $resp['response_message'] ?? 'Account not found or institution unavailable.';
                    return back()->withErrors(['nfs_reference' => $msg]);
                }
                $nfsName = $kazang->extractNfsName($resp);
            }

            if (!$nfsName) {
                return back()->withErrors(['nfs_reference' =>
                    'Could not retrieve account holder name from institution. Please check the account number.']);
            }
            $signupName = trim($customer->first_name . ' ' . $customer->last_name);
            if (!$kazang->nameMatches($signupName, $nfsName)) {
                return back()->withErrors(['nfs_reference' =>
                    'Name on record (' . $nfsName . ') does not match your registered name. Please check your details.']);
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

        // ── Liveness check: frame1 vs frame2, frame2 vs frame3 ──
        $livenessError = null;
        foreach ([[$selfieB64, $selfie2B64], [$selfie2B64, $selfie3B64]] as [$imgA, $imgB]) {
            if (!$imgA || !$imgB || $livenessError) continue;
            try {
                $lvResp = Http::timeout(30)->post(config('services.face.url') . '/api/compare', [
                    'org_id'  => config('services.face.org_id'),
                    'api_key' => config('services.face.key'),
                    'image1'  => $imgA,
                    'image2'  => $imgB,
                ]);
                $lvData = $lvResp->json();
                if (isset($lvData['matched']) && $lvData['matched'] === false) {
                    $livenessError = 'Liveness check failed — captured frames do not match. Please retake your selfie.';
                }
            } catch (\Throwable $e) {
                Log::error('Liveness check failed', ['error' => $e->getMessage()]);
            }
        }
        if ($livenessError) {
            return back()->withErrors(['selfie_data' => $livenessError]);
        }

        // ── Government ID ────────────────────────────────────────
        $govIdFile = $request->file('government_id');
        $govIdPath = $govIdFile->store('uploads/kyc/docs', 'public');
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
                $faceData = $faceResp->json();
                if (isset($faceData['matched']) && $faceData['matched'] === false) {
                    return back()->withErrors(['selfie_data' =>
                        'Face on your ID does not match your selfie (similarity: ' . ($faceData['similarity'] ?? 'n/a') . '). Please retake your selfie or use a clearer ID document.']);
                }
            } catch (\Throwable $e) {
                Log::error('Face compare failed', ['error' => $e->getMessage()]);
            }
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
                        'purpose_of_wallet' => request()->input('wallet_purpose'),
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
            $existingCustomer->update(['registration_status' => 'approved']);

            $kycCase = KycCase::create([
                'customer_id'       => $existingCustomer->id,
                'status'            => 'approved',
                'submitted_at'      => now(),
                'decided_at'        => now(),
                'decision_reason'   => $reason,
                'source_of_funds'   => $request->input('source_of_funds'),
                'purpose_of_wallet' => $request->input('wallet_purpose'),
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
