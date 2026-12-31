<?php

namespace Tests\Feature\Transaksi;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — Alur Penjualan Tunai (PenjualantunaiController).
 *
 * Alur: store() header (no_penjualan via stored function) -> storedetail()
 * memanggil pengambilan_penjualan() -> jurnal() memanggil jurnal_penjualan_tunai().
 *
 * jurnal_penjualan_tunai() membuat jurnal dari id_akun_kas (header),
 * id_akun_penjualan & id_akun_hpp (item). Pada header tanpa baris detail, fungsi
 * sempat menyisipkan jurnal_header lalu gagal pada jurnal_detail (not_null_violation)
 * dan mengembalikan 'Data gagal masuk, ada isian mandatory yang kosong'.
 * Test mengunci perilaku Laravel 10.
 */
class PenjualanTunaiTest extends BusinessTestCase
{
    use SeedsMasterData;

    private function bootMasterData(int $userId): array
    {
        $idPelanggan = $this->makePelanggan($userId);
        $idKas = $this->makeKas($userId);

        return compact('idPelanggan', 'idKas');
    }

    public function test_index_lists_penjualan_tunai(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/penjualantunai')
            ->assertOk()
            ->assertViewHas('title', 'Penjualan Tunai');
    }

    public function test_store_header_generates_no_penjualan_and_redirects_to_detail(): void
    {
        $user = $this->makeUser();
        $m = $this->bootMasterData($user->id);

        $response = $this->actingAs($user)->post('/penjualantunai/store', [
            'tgl_penjualan' => '2024-02-20',
            'keterangan'    => 'Penjualan kursi',
            'id_pelanggan'  => $m['idPelanggan'],
            'kas'           => $m['idKas'],
        ]);

        $row = DB::table('penjualan_tunai_header')
            ->where('id_pelanggan', $m['idPelanggan'])->first();

        $this->assertNotNull($row, 'Header penjualan tunai harus tersimpan');
        $this->assertNotEmpty($row->no_penjualan_header, 'no_penjualan() harus menghasilkan nomor');
        $response->assertRedirect('/penjualantunai/detail/'.$row->id_penjualan_tunai_header);
    }

    public function test_store_header_requires_mandatory_fields(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/penjualantunai/create')
            ->post('/penjualantunai/store', [])
            ->assertSessionHasErrors(['tgl_penjualan', 'keterangan', 'id_pelanggan', 'kas']);
    }

    public function test_jurnal_on_header_without_detail_returns_mandatory_violation_message(): void
    {
        $user = $this->makeUser();
        $m = $this->bootMasterData($user->id);

        $idHeader = DB::table('penjualan_tunai_header')->insertGetId([
            'no_penjualan_header' => 'SJ'.fake()->unique()->numberBetween(1000, 9999),
            'tgl_penjualan'       => '2024-02-20',
            'keterangan'          => 'tanpa detail',
            'id_pelanggan'        => $m['idPelanggan'],
            'id_kas'              => $m['idKas'],
            'created_at'          => now(),
            'user_id_created'     => $user->id,
        ], 'id_penjualan_tunai_header');

        // Perilaku NYATA (dikonfirmasi oleh runtime PostgreSQL): header ADA, jadi
        // loop header berjalan dan sempat INSERT jurnal_header. Karena tidak ada
        // baris detail, nilai wajib pada jurnal_detail menjadi NULL -> memicu
        // not_null_violation -> blok EXCEPTION fungsi mengembalikan
        // 'Data gagal masuk, ada isian mandatory yang kosong'.
        $this->actingAs($user)->get('/penjualantunai/jurnal/'.$idHeader)
            ->assertRedirect('penjualantunai')
            ->assertSessionHas('success', 'Data gagal masuk, ada isian mandatory yang kosong');

        // Efek INSERT jurnal_header di dalam blok plpgsql ikut ter-rollback ketika
        // exception ditangani, sehingga tidak ada jurnal yang menetap.
        $this->assertDatabaseMissing('jurnal_header', [
            'id_transaksi'    => $idHeader,
            'jenis_transaksi' => 'penjualan tunai',
        ]);
    }

    public function test_guest_cannot_access_penjualan_tunai(): void
    {
        $this->get('/penjualantunai')->assertRedirect('/login');
    }
}
