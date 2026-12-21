<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpRequest extends Model {
    protected $table    = 'otp_requests';
    public $timestamps  = false;
    protected $guarded  = [];
    protected $casts    = ['expires_at' => 'datetime', 'created_at' => 'datetime'];

    public function isExpired(): bool {
        return now()->gt($this->expires_at);
    }

    public function isLocked(): bool {
        return $this->attempts >= 3;
    }
}
