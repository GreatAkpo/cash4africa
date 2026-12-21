<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletBalance extends Model {
    protected $table = 'wallet_balances';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts   = [
        'available_balance' => 'float',
        'pending_balance'   => 'float',
        'ledger_balance'    => 'float',
    ];

    public function wallet(): BelongsTo { return $this->belongsTo(Wallet::class); }

    public function getSymbolAttribute(): string {
        return ['NGN'=>'\u20a6','USD'=>'$','GBP'=>'\u00a3','EUR'=>'\u20ac',
                'GHS'=>'\u20b5','ZMW'=>'K'][$this->currency] ?? ($this->currency.' ');
    }
    public function getFlagAttribute(): string {
        return ['NGN'=>'🇳🇬','USD'=>'🇺🇸','GBP'=>'🇬🇧','EUR'=>'🇪🇺',
                'GHS'=>'🇬🇭','ZMW'=>'🇿🇲'][$this->currency] ?? '🌍';
    }
    public function getNameAttribute(): string {
        return ['NGN'=>'Nigerian Naira','USD'=>'US Dollar','GBP'=>'British Pound',
                'EUR'=>'Euro','GHS'=>'Ghana Cedi','ZMW'=>'Zambian Kwacha'][$this->currency] ?? $this->currency;
    }
}
