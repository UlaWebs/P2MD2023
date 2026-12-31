<?php

namespace Tests\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Helper seeding master data untuk Tier B (PostgreSQL).
 *
 * Tujuan: menyediakan primitive pembuat baris master data (akun, jenis_akun,
 * item, dll.) yang BERSIH dan REUSABLE, dipakai bersama oleh test master data
 * (tahap 1) maupun test transaksi (tahap 2). Semua helper menulis lewat query
 * builder (DB::table) agar tidak terganjal mass-assignment guard pada model
 * dan mengisi kolom NOT NULL sesuai skema pgsql.
 *
 * Catatan: dipanggil di dalam test yang meng-extend BusinessTestCase, sehingga
 * koneksi default sudah 'pgsql_testing' dan seluruh insert otomatis di-rollback
 * oleh DatabaseTransactions setelah tiap test.
 */
trait SeedsMasterData
{
    /** Buat user dan kembalikan instance (untuk actingAs + kolom audit). */
    protected function makeUser(): User
    {
        return User::factory()->create();
    }

    /** Buat satu jenis_akun minimal, kembalikan id_jenis_akun. */
    protected function makeJenisAkun(int $userId, array $overrides = []): int
    {
        return DB::table('jenis_akun')->insertGetId(array_merge([
            'nama_jenis_akun' => 'Aktiva Lancar',
            'created_at'      => now(),
            'user_id_created' => $userId,
            'is_group'        => false,
            'kode_tipe_akun'  => 'AL',
            'posisi'          => 'debit',
        ], $overrides), 'id_jenis_akun');
    }

    /** Buat satu akun, kembalikan id_akun. Membuat jenis_akun bila tak diberikan. */
    protected function makeAkun(int $userId, array $overrides = []): int
    {
        $idJenis = $overrides['id_jenis_akun'] ?? $this->makeJenisAkun($userId);
        unset($overrides['id_jenis_akun']);

        return DB::table('akun')->insertGetId(array_merge([
            'kode_akun'       => '1-'.fake()->unique()->numberBetween(1000, 9999),
            'nama_akun'       => 'Akun '.fake()->word(),
            'created_at'      => now(),
            'user_id_created' => $userId,
            'id_jenis_akun'   => $idJenis,
        ], $overrides), 'id_akun');
    }

    /** Buat satu kas, kembalikan id_kas. */
    protected function makeKas(int $userId, ?int $idAkunKas = null): int
    {
        return DB::table('kas')->insertGetId([
            'nama_kas'        => 'Kas '.fake()->word(),
            'id_akun_kas'     => $idAkunKas ?? $this->makeAkun($userId),
            'created_at'      => now(),
            'user_id_created' => $userId,
        ], 'id_kas');
    }

    /** Buat satu pekerja, kembalikan id_pekerja. */
    protected function makePekerja(int $userId, array $overrides = []): int
    {
        return DB::table('pekerja')->insertGetId(array_merge([
            'nama_pekerja'    => 'Pekerja '.fake()->firstName(),
            'created_at'      => now(),
            'user_id_created' => $userId,
        ], $overrides), 'id_pekerja');
    }

    /**
     * Buat satu item langsung di DB (tanpa lewat controller/stored function),
     * kembalikan id_item. Berguna sebagai prasyarat transaksi.
     */
    protected function makeItem(int $userId, array $overrides = []): int
    {
        return DB::table('item')->insertGetId(array_merge([
            'nama_item'       => 'Item '.fake()->unique()->word(),
            'satuan'          => 'pcs',
            'jenis_item'      => 'Bahan Baku',
            'kode_item'       => 'BB'.fake()->unique()->numberBetween(100, 999),
            'created_at'      => now(),
            'user_id_created' => $userId,
        ], $overrides), 'id_item');
    }

    /** Buat satu supplier, kembalikan id_supplier. */
    protected function makeSupplier(int $userId, array $overrides = []): int
    {
        return DB::table('supplier')->insertGetId(array_merge([
            'nama_supplier'               => 'Supplier '.fake()->company(),
            'alamat_supplier'             => fake()->address(),
            'jenis_supplier'              => 'Bahan Baku',
            'id_akun_hutang'              => $this->makeAkun($userId),
            'id_akun_uang_muka_pembelian' => $this->makeAkun($userId),
            'created_at'                  => now(),
            'user_id_created'             => $userId,
        ], $overrides), 'id_supplier');
    }

    /** Buat satu vendor, kembalikan id_vendor. */
    protected function makeVendor(int $userId, array $overrides = []): int
    {
        return DB::table('vendor')->insertGetId(array_merge([
            'nama_vendor'     => 'Vendor '.fake()->company(),
            'alamat_vendor'   => fake()->address(),
            'id_akun_hutang'  => $this->makeAkun($userId),
            'created_at'      => now(),
            'user_id_created' => $userId,
        ], $overrides), 'id_vendor');
    }

    /**
     * Seed satu baris akun_default (mapping akun untuk jurnal otomatis).
     *
     * $key adalah id_akun_default sesuai yang dipakai aplikasi, mis.:
     * 'ppn masukan', 'ppn keluaran', 'laba ditahan', 'laba rugi', 'saldo awal',
     * 'kerugian pelepasan aset', 'keuntungan pelepasan aset'.
     * Mengembalikan id_akun yang dipetakan.
     */
    protected function makeAkunDefault(string $key, int $idAkun, int $userId): int
    {
        DB::table('akun_default')->updateOrInsert(
            ['id_akun_default' => $key],
            [
                'id_akun'         => $idAkun,
                'keterangan'      => $key,
                'user_id_created' => $userId,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]
        );

        return $idAkun;
    }

    /** Buat satu pelanggan, kembalikan id_pelanggan. */
    protected function makePelanggan(int $userId, array $overrides = []): int
    {
        return DB::table('pelanggan')->insertGetId(array_merge([
            'nama_pelanggan'  => 'Pelanggan '.fake()->company(),
            'alamat_pelanggan'=> fake()->address(),
            'kode_pelanggan'  => 'CST'.fake()->unique()->numberBetween(1000, 9999),
            'id_akun_piutang' => $this->makeAkun($userId),
            'created_at'      => now(),
            'user_id_created' => $userId,
        ], $overrides), 'id_pelanggan');
    }

    /** Buat satu baris persediaan untuk item, kembalikan id_persediaan_header. */
    protected function makePersediaan(int $userId, int $idItem, array $overrides = []): int
    {
        return DB::table('persediaan')->insertGetId(array_merge([
            'tgl_persediaan'  => '2024-01-10',
            'keterangan'      => 'seed persediaan',
            'id_item'         => $idItem,
            'kuantitas'       => 100,
            'harga_satuan'    => 2500,
            'created_at'      => now(),
            'user_id_created' => $userId,
        ], $overrides), 'id_persediaan_header');
    }

    /** Buat satu pemesanan_header, kembalikan id_pemesanan_header. */
    protected function makePemesananHeader(int $userId, array $overrides = []): int
    {
        return DB::table('pemesanan_header')->insertGetId(array_merge([
            'no_pemesanan'       => 'PO'.fake()->unique()->numberBetween(1000, 9999),
            'tgl_pemesanan'      => '2024-01-10',
            'keterangan'         => 'seed pemesanan',
            'id_supplier'        => $this->makeSupplier($userId),
            'status'             => 'Pending',
            'tgl_jatuh_tempo'    => '2024-02-10',
            'alamat_pengiriman'  => 'Gudang Pusat',
            'id_kas'             => $this->makeKas($userId),
            'nominal_uang_muka'  => 0,
            'created_at'         => now(),
            'user_id_created'    => $userId,
        ], $overrides), 'id_pemesanan_header');
    }
}
