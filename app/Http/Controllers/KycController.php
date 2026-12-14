<?php
namespace App\Http\Controllers;
use App\Helpers\C4A;
use App\Models\{Customer, KycCase, KycDocument, Wallet};
use App\Services\KazangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KycController extends Controller {

    public function show() {
        $customer = Auth::user()->customer;
        if ($customer && $customer->isApproved()) {
            return redirect('/dashboard');
        }
        $institutions = [];
        $kazangError  = false;
        if ($customer && $customer->country_code === 'ZM') {
            $kazang = new KazangService();
            $uuid   = $kazang->auth();
            if ($uuid) {
                $institutions = $kazang->getNfsInstitutions($uuid);
            } else {
                $kazangError = true;
            }
        }
        return view('kyc.index', compact('customer','institutions','kazangError'));
    }

    public function process(Request $request) {
        $user     = Auth::user();
        $customer = $user->customer;
        $isZm     = $customer->country_code === 'ZM';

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
            $signupName = trim($customer->first_name.' '.$customer->last_name);
            if (!$kazang->nameMatches($signupName, $nfsName)) {
                return back()->withErrors(['nfs_reference' =>
                    'Name on record ('.$nfsName.') does not match your registered name. Please check your details.']);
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
                $file = 'selfie_'.date('Ymd_His').'_'.bin2hex(random_bytes(4)).'.'.$ext;
                file_put_contents($dir.'/'.$file, $binary, LOCK_EX);
                $selfiePath = 'uploads/kyc/selfies/'.$file;
                $selfieB64  = $selfieData;
            }
        }
        if (!$selfiePath) {
            return back()->withErrors(['selfie_data' => 'Selfie could not be processed. Please retake.']);
        }

        // ── Selfie frame 2 (liveness) — keep as base64 only ─────
        $selfie2B64 = null;
        $selfieData2 = $request->input('selfie_data_2');
        if ($selfieData2 && preg_match('#^data:image/(jpeg|jpg|png|webp);base64,#i', $selfieData2)) {
            $bin2 = base64_decode(substr($selfieData2, strpos($selfieData2, ',') + 1), true);
            if ($bin2 && strlen($bin2) <= 8 * 1024 * 1024) {
                $selfie2B64 = $selfieData2;
            }
        }

        // ── Liveness check: frame 1 vs frame 2 ──────────────────
        // Both frames were auto-captured seconds apart; they must show the same live face.
        if ($selfie2B64 && $selfieB64) {
            try {
                $lvResp = Http::timeout(30)->post(config('services.face.url').'/api/compare', [
                    'org_id' => config('services.face.org_id'),
                    'api_key' => config('services.face.key'),
                    'image1' => $selfieB64,
                    'image2' => $selfie2B64,
                ]);
                $lvData = $lvResp->json();
                if (isset($lvData['matched']) && $lvData['matched'] === false) {
                    return back()->withErrors(['selfie_data' =>
                        'Liveness check failed — the two captured frames do not match. Please retake your selfie.']);
                }
            } catch (\Throwable $e) {
                Log::error('Liveness check failed', ['error' => $e->getMessage()]);
            }
        }

        // ── Government ID ────────────────────────────────────────
        $govIdFile = $request->file('government_id');
        $govIdPath = $govIdFile->store('uploads/kyc/docs', 'public');
        $govIdB64  = null;
        if (in_array(strtolower($govIdFile->getClientOriginalExtension()), ['jpg','jpeg','png'])) {
            $govIdBytes = file_get_contents(storage_path('app/public/'.$govIdPath));
            $govIdB64   = 'data:image/'.strtolower($govIdFile->getClientOriginalExtension()).';base64,'.base64_encode($govIdBytes);
        }

        // ── Face match (selfie vs govt ID) ───────────────────────
        if ($govIdB64 && $selfieB64) {
            try {
                $faceResp = Http::timeout(30)->post(config('services.face.url').'/api/compare', [
                    'org_id' => config('services.face.org_id'),
                    'api_key' => config('services.face.key'),
                    'image1' => $govIdB64,
                    'image2' => $selfieB64,
                ]);
                $faceData = $faceResp->json();
                if (isset($faceData['matched']) && $faceData['matched'] === false) {
                    return back()->withErrors(['selfie_data' =>
                        'Face on your ID does not match your selfie (similarity: '.($faceData['similarity'] ?? 'n/a').'). Please retake your selfie or use a clearer ID document.']);
                }
            } catch (\Throwable $e) {
                Log::error('Face compare failed', ['error' => $e->getMessage()]);
                // Non-blocking: log and continue if face API is down
            }
        }

        // ── Proof of address ────────────────────────────────────
        $poaPath = $request->file('proof_address')->store('uploads/kyc/docs', 'public');

        // ── Update customer ──────────────────────────────────────
        $customer->update(['registration_status' => 'approved']);

        // ── KYC case ─────────────────────────────────────────────
        $reason = $isZm ? 'NFS name match passed' : 'Prototype auto-approved';
        $kycCase = KycCase::create([
            'customer_id'       => $customer->id,
            'status'            => 'approved',
            'submitted_at'      => now(),
            'decided_at'        => now(),
            'decision_reason'   => $reason,
            'source_of_funds'   => $request->input('source_of_funds'),
            'purpose_of_wallet' => $request->input('wallet_purpose'),
        ]);

        // ── KYC documents ────────────────────────────────────────
        foreach (['selfie' => $selfiePath, 'government_id' => $govIdPath, 'proof_address' => $poaPath] as $type => $path) {
            KycDocument::create([
                'kyc_id'        => $kycCase->id,
                'document_type' => $type,
                'object_key'    => $path,
                'encrypted'     => 0,
            ]);
        }

        // ── Set wallet session (wallet created at signup) ────────
        $wallet = Wallet::where('customer_id', $customer->id)->where('status','active')->first();
        session(['wallet_id' => $wallet?->id]);

        return redirect('/dashboard')->with('success', 'KYC verified. Your wallet is now active!');
    }
}
