<?php
namespace App\Helpers;

class C4A {
    public static function genRef(string $prefix): string {
        return $prefix.'-'.strtoupper(bin2hex(random_bytes(5)));
    }
    public static function genOtp(): string {
        return str_pad((string)random_int(100000,999999),6,'0',STR_PAD_LEFT);
    }
    public static function symbol(string $c): string {
        return ['NGN'=>'₦','USD'=>'$','GBP'=>'£','EUR'=>'€','GHS'=>'₵','ZMW'=>'K'][$c] ?? ($c.' ');
    }
    public static function flag(string $c): string {
        return ['NGN'=>'🇳🇬','USD'=>'🇺🇸','GBP'=>'🇬🇧','EUR'=>'🇪🇺','GHS'=>'🇬🇭','ZMW'=>'🇿🇲'][$c] ?? '🌍';
    }
    public static function countryCode(string $c): string {
        return ['Nigeria'=>'NG','Ghana'=>'GH','Kenya'=>'KE','Zambia'=>'ZM',
                'South Africa'=>'ZA','United Kingdom'=>'GB'][$c] ?? 'NG';
    }
    public static function createWallets(int $customerId, string $baseCurrency): array {
        $db  = \DB::connection()->getPdo();
        $ref = self::genRef('C4A');
        $st  = $db->prepare('INSERT INTO wallets (customer_id,wallet_reference,base_currency,status,issued_at) VALUES (?,?,?,\'active\',NOW())');
        $st->execute([$customerId,$ref,$baseCurrency]);
        $wid = (int)$db->lastInsertId();
        foreach (['NGN','USD','GBP','EUR'] as $cur) {
            $db->prepare('INSERT IGNORE INTO wallet_balances (wallet_id,currency) VALUES (?,?)')->execute([$wid,$cur]);
        }
        if (!in_array($baseCurrency,['NGN','USD','GBP','EUR'],true)) {
            $db->prepare('INSERT IGNORE INTO wallet_balances (wallet_id,currency) VALUES (?,?)')->execute([$wid,$baseCurrency]);
        }
        return ['wallet_id'=>$wid,'wallet_reference'=>$ref];
    }
}
