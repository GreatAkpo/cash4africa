<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class KycDocument extends Model {
    protected $table = 'kyc_documents';
    public $timestamps = false;
    protected $guarded = [];
}
