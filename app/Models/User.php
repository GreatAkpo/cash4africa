<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable {
    protected $table = 'users';
    public $timestamps = false;
    protected $guarded  = [];
    protected $hidden   = ['password_hash'];

    public function getAuthPassword(): string { return $this->password_hash; }
    public function getRememberToken(): ?string { return null; }
    public function setRememberToken($v): void {}
    public function getRememberTokenName(): string { return ''; }

    public function customer(): HasOne { return $this->hasOne(Customer::class); }
    public function isAdmin(): bool    { return (int)$this->role_id === 1; }
}
