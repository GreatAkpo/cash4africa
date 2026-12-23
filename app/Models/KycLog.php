<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KycLog extends Model {
    protected $fillable = [
        'customer_id', 'country_code', 'nfs_reference', 'nfs_name',
        'signup_name', 'name_matched', 'selfie_path', 'gov_id_path',
        'face_matched', 'face_similarity', 'outcome',
        'kazang_request', 'kazang_response',
    ];

    protected $casts = [
        'kazang_request'  => 'array',
        'kazang_response' => 'array',
        'name_matched'    => 'boolean',
        'face_matched'    => 'boolean',
    ];
}
