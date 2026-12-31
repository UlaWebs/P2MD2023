<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

/**
 * Base test untuk Tier B (alur bisnis).
 *
 * Mengapa tidak RefreshDatabase + SQLite?
 * - Skema bisnis P2MD2023 (53 tabel, 51 stored function plpgsql, 51 sequence)
 *   TIDAK dikelola lewat migration Laravel. Ia datang dari
 *   database/schema/pgsql-schema.sql dan hanya bisa dijalankan di PostgreSQL.
 * - Banyak controller memanggil stored function PostgreSQL (mis. kode_pelanggan(),
 *   jurnal_penjualan_tunai(), no_jurnal_umum()) yang tidak ada padanannya di SQLite.
 *
 * Karena itu Tier B berjalan di PostgreSQL asli (koneksi 'pgsql_testing') yang
 * sudah dimuati skema tersebut. Tiap test dibungkus DatabaseTransactions sehingga
 * seluruh perubahan di-rollback setelah test; data uji tidak menetap dan skema
 * + stored function tetap utuh (tidak di-drop/migrate ulang).
 *
 * Test yang meng-extend kelas ini otomatis di-skip bila database PostgreSQL
 * testing belum tersedia, supaya suite Tier A (auth) tetap bisa jalan sendiri
 * di lingkungan tanpa PostgreSQL (mis. CI minimal / sandbox).
 */
abstract class BusinessTestCase extends TestCase
{
    use DatabaseTransactions;

    /**
     * Koneksi yang dipakai DatabaseTransactions untuk rollback.
     */
    protected $connectionsToTransact = ['pgsql_testing'];

    protected function setUp(): void
    {
        parent::setUp();

        // Arahkan koneksi default ke PostgreSQL testing untuk durasi test ini.
        config(['database.default' => 'pgsql_testing']);

        $this->ensurePostgresTestingAvailable();
    }

    /**
     * Skip (bukan fail) jika PostgreSQL testing belum siap: koneksi gagal atau
     * skema belum dimuat (tabel inti / stored function tidak ada).
     */
    protected function ensurePostgresTestingAvailable(): void
    {
        try {
            DB::connection('pgsql_testing')->getPdo();
        } catch (\Throwable $e) {
            $this->markTestSkipped(
                'PostgreSQL testing (pgsql_testing) tidak tersedia: '.$e->getMessage().
                ' — muat database/schema/pgsql-schema.sql ke DB test lebih dulu.'
            );
        }

        $hasTable = DB::connection('pgsql_testing')
            ->selectOne("SELECT to_regclass('public.pelanggan') AS t")->t ?? null;

        $hasFunction = DB::connection('pgsql_testing')->selectOne(
            "SELECT 1 AS ok FROM pg_proc WHERE proname = 'kode_pelanggan' LIMIT 1"
        );

        if (! $hasTable || ! $hasFunction) {
            $this->markTestSkipped(
                'Skema bisnis belum dimuat ke pgsql_testing (tabel pelanggan atau '.
                'fungsi kode_pelanggan() tidak ditemukan). Jalankan pemuatan '.
                'database/schema/pgsql-schema.sql lebih dulu.'
            );
        }
    }
}
