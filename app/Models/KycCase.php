<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class KycCase extends Model {
    protected $table = 'kyc_cases';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts   = ['submitted_at'=>'datetime','decided_at'=>'datetime'];

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function documents(): HasMany  { return $this->hasMany(KycDocument::class,'kyc_id'); }
}
