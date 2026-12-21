<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LedgerAccount extends Model {
    protected $table = 'ledger_accounts';
    public $timestamps = false;
    protected $guarded = [];

    public function wallet(): BelongsTo { return $this->belongsTo(Wallet::class); }
}
