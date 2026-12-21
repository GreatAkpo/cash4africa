<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LedgerTransaction extends Model {
    protected $table = 'ledger_transactions';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts   = ['created_at'=>'datetime','posted_at'=>'datetime'];

    public function entries(): HasMany { return $this->hasMany(LedgerEntry::class); }
}
