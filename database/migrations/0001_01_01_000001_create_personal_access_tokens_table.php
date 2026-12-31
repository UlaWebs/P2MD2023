<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel personal_access_tokens milik Laravel Sanctum, untuk keperluan TESTING.
 *
 * Kolom expires_at mengikuti Sanctum 4. Jika saat ini masih Sanctum 3, kolom ini
 * tetap aman dibuat (hanya tidak dipakai). Migration ini memudahkan verifikasi
 * proteksi route auth:sanctum tanpa bergantung pada skema PostgreSQL produksi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
