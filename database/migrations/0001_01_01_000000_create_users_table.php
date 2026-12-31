<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel bawaan framework untuk keperluan TESTING saja.
 *
 * Catatan penting: skema bisnis aplikasi (akun, pelanggan, jurnal, dll.) TIDAK
 * dikelola lewat migration ini — skema itu dibuat manual di PostgreSQL dan
 * disediakan terpisah lewat database/schema/pgsql-schema.sql. Migration ini hanya
 * menyediakan tabel standar Laravel (users, password reset, sessions) supaya
 * safety-net test autentikasi (Tier A) bisa berjalan di SQLite in-memory saat
 * CI/lokal, independen dari skema PostgreSQL produksi.
 *
 * Tabel personal_access_tokens TIDAK dibuat di sini: Laravel Sanctum sudah
 * mendaftarkan migration-nya sendiri secara otomatis. Menambahkannya manual
 * menyebabkan error "table personal_access_tokens already exists".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
