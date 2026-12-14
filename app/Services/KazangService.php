<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KazangService {

    private string $baseUrl;
    private string $username;
    private string $password;
    private string $channel;

    public function __construct() {
        $this->baseUrl  = rtrim(config('services.kazang.url'), '/');
        $this->username = config('services.kazang.username');
        $this->password = config('services.kazang.password');
        $this->channel  = config('services.kazang.channel');
    }

    public function auth(): ?string {
        try {
            $r = Http::timeout(30)->post($this->baseUrl.'/authClient', [
                'username'      => $this->username,
                'password'      => $this->password,
                'channel'       => $this->channel,
                'serial_number' => 'C4A-WEB',
                'time_stamp'    => now()->format('Y-m-d H:i:s'),
            ]);
            $data = $r->json();
            if (($data['response_code'] ?? '1') === '0') {
                return $data['session_uuid'];
            }
            Log::error('Kazang auth failed', ['response' => $data]);
            return null;
        } catch (\Throwable $e) {
            Log::error('Kazang auth exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function getNfsInstitutions(string $sessionUuid): array {
        try {
            $r = Http::timeout(30)->post($this->baseUrl.'/productList', [
                'session_uuid' => $sessionUuid,
            ]);
            $data = $r->json();
            if (($data['response_code'] ?? '1') !== '0') return [];
            return collect($data['product_list'] ?? [])
                ->filter(fn($p) => ($p['method_name'] ?? '') === 'nfsCashIn')
                ->filter(fn($p) => config('app.debug') || ($p['product_provider'] ?? '') !== 'NFS Simulator')
                ->values()
                ->toArray();
        } catch (\Throwable $e) {
            Log::error('Kazang productList exception', ['error' => $e->getMessage()]);
            return [];
        }
    }

    public function nfsCashInStep1(string $sessionUuid, int $productId, string $reference): array {
        try {
            $r = Http::timeout(60)->post($this->baseUrl.'/nfsCashIn', [
                'session_uuid'     => $sessionUuid,
                'product_id'       => $productId,
                'reference'        => $reference,
                'amount'           => '100',
                'sender_name'      => 'Cash4Africa KYC',
                'sender_reference' => 'KYCVERIFY',
            ]);
            return $r->json() ?? [];
        } catch (\Throwable $e) {
            Log::error('Kazang nfsCashIn exception', ['error' => $e->getMessage()]);
            return [];
        }
    }

    public function extractNfsName(array $response): ?string {
        foreach (['account_holder_name','account_name','customer_name'] as $f) {
            if (!empty($response[$f])) return trim($response[$f]);
        }
        foreach (['confirmation_message','data_caption'] as $f) {
            if (!empty($response[$f])) {
                if (preg_match('/Name\s*:\s*(.+)/i', $response[$f], $m))
                    return trim($m[1]);
            }
        }
        return null;
    }

    public function extractNfsAddress(array $response): ?string {
        foreach (['account_address','customer_address'] as $f) {
            if (!empty($response[$f])) return trim($response[$f]);
        }
        foreach (['confirmation_message','data_caption'] as $f) {
            if (!empty($response[$f])) {
                if (preg_match('/Address\s*:\s*(.+)/i', $response[$f], $m))
                    return trim($m[1]);
            }
        }
        return null;
    }

    public function nameMatches(string $signupName, string $nfsName): bool {
        $norm = fn($s) => strtolower(preg_replace('/\s+/', ' ', trim($s)));
        $a = $norm($signupName);
        $b = $norm($nfsName);
        if ($a === $b) return true;
        $aWords = array_values(array_filter(explode(' ', $a), fn($w) => strlen($w) > 1));
        $bWords = explode(' ', $b);
        $hits = count(array_intersect($aWords, $bWords));
        if ($hits >= min(2, count($aWords))) return true;
        similar_text($a, $b, $pct);
        return $pct >= 70.0;
    }
}
