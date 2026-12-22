<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kyc_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('country_code', 5)->nullable();
            $table->string('nfs_reference', 30)->nullable();
            $table->string('nfs_name', 120)->nullable();
            $table->string('signup_name', 120)->nullable();
            $table->boolean('name_matched')->nullable();
            $table->string('selfie_path')->nullable();
            $table->string('gov_id_path')->nullable();
            $table->boolean('face_matched')->nullable();
            $table->decimal('face_similarity', 6, 4)->nullable();
            $table->string('outcome', 50)->nullable();
            $table->json('kazang_request')->nullable();
            $table->json('kazang_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('kyc_logs');
    }
};
