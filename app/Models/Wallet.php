<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Wallet extends Model {
    protected $table = 'wallets';
    public $timestamps = false;
    protected $guarded = [];

    public function customer(): BelongsTo  { return $this->belongsTo(Customer::class); }
    public function balances(): HasMany    { return $this->hasMany(WalletBalance::class); }
}
