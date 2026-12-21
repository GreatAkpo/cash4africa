<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasOne};

class Customer extends Model {
    protected $table = 'customers';
    public $timestamps = false;
    protected $guarded = [];

    public function user(): BelongsTo  { return $this->belongsTo(User::class); }
    public function wallet(): HasOne   { return $this->hasOne(Wallet::class); }

    public function getFullNameAttribute(): string {
        return trim($this->first_name.' '.$this->last_name);
    }
    public function getInitialsAttribute(): string {
        return strtoupper(substr($this->first_name,0,1).substr($this->last_name,0,1));
    }
    public function isApproved(): bool { return $this->registration_status === 'approved'; }
}
