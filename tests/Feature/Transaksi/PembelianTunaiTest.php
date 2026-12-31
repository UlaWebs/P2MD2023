<?php

namespace Tests\Feature\Transaksi;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — Alur Pembelian Tunai (PembeliantunaiController).
 *
 * Alur: store() header -> storedetail() detail + persediaan -> jurnal() yang
 * memanggil stored function PostgreSQL jurnal_pembelian_tunai(). Fungsi itu
 * membaca akun_default['ppn masukan']; bila kosong ia mengembalikan pesan
 * "Akun PPN Masukan Belum Diisi" dan TIDAK membuat jurnal.
 *
 * Test mengunci perilaku NYATA Laravel 10 sebagai baseline pra-upgrade.
 */
class PembelianTunaiTest extends BusinessTestCase
{
    use SeedsMasterData;

    /** Prasyarat: item (dengan akun persediaan), supplier, kas. */
    private function bootMasterData(int $userId): array
    {
        $idAkunPersediaan = $this->makeAkun($userId);
        $idItem = $this->makeItem($userId, [
            'jenis_item'         => 'Bahan Baku',
            'id_akun_persediaan' => $idAkunPersediaan,
        ]);
        $idSupplier = $this->makeSupplier($userId, ['jenis_supplier' => 'Bahan Baku']);
        $idKas = $this->makeKas($userId);

        return compact('idItem', 'idSupplier', 'idKas', 'idAkunPersediaan');
    }

    public function test_index_lists_pembelian_tunai(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/pembeliantunai')
            ->assertOk()
            ->assertViewHas('title', 'Pembelian Tunai');
    }

    public function test_store_header_generates_no_pembelian_and_redirects_to_detail(): void
    {
        $user = $this->makeUser();
        $m = $this->bootMasterData($user->id);

        $response = $this->actingAs($user)->post('/pembeliantunai/store', [
            'tanggal_pembelian_tunai'   => '2024-01-15',
            'keterangan'                => 'Pembelian rotan',
            'id_supplier'               => $m['idSupplier'],
            'kas'                       => $m['idKas'],
            'no_faktur_pembelian_tunai' => 'FK-001',
        ]);

        $row = DB::table('pembelian_tunai_header')
            ->where('no_faktur_pembelian_tunai', 'FK-001')->first();

        $this->assertNotNull($row, 'Header pembelian tunai harus tersimpan');
        $this->assertNotEmpty($row->no_pembelian_tunai, 'no_pembelian() harus menghasilkan nomor');
        $response->assertredirect('/pembeliantunai/detail/'.$row->id_pembelian_tunai_header);
    }

    public function test_store_header_requires_mandatory_fields(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/pembeliantunai/create')
            ->post('/pembeliantunai/store', [])
            ->assertSessionHasErrors([
                'tanggal_pembelian_tunai', 'keterangan', 'id_supplier', 'kas',
                'no_faktur_pembelian_tunai',
            ]);
    }

    public function test_storedetail_creates_detail_and_persediaan(): void
    {
        $user = $this->makeUser();
        $m = $this->bootMasterData($user->id);
        $idHeader = $this->seedHeader($user->id, $m);

        $this->actingAs($user)->post('/pembeliantunai/storedetail', [
            'id_pembelian_tunai_header' => $idHeader,
            'id_item'                   => $m['idItem'],
            'id_item_satuan'            => 0, // pakai satuan dasar
            'kuantitas'                 => 10,
            'ppn'                       => 'f', // tanpa ppn
            'harga_satuan'              => 5000,
            'tanggal_pembelian_tunai'   => '2024-01-15',
            'no_pembelian_tunai'        => 'dummy',
        ])->assertRedirect('/pembeliantunai/detail/'.$idHeader);

        $detail = DB::table('pembelian_tunai_detail')
            ->where('id_pembelian_tunai_header', $idHeader)->first();
        $this->assertNotNull($detail);
        $this->assertEquals(10, (int) $detail->kuantitas);
        $this->assertEquals(5000, (int) $detail->base_price);
        $this->assertEquals(0, (int) $detail->ppn);

        // storedetail juga mencatat ke persediaan (id_item_satuan == 0).
        $this->assertDatabaseHas('persediaan', [
            'id_pembelian_tunai_detail' => $detail->id_pembelian_tunai_detail,
            'id_item'                   => $m['idItem'],
        ]);
    }

    public function test_jurnal_returns_warning_when_akun_default_ppn_masukan_missing(): void
    {
        $user = $this->makeUser();
        $m = $this->bootMasterData($user->id);
        $idHeader = $this->seedHeader($user->id, $m);
        $this->seedDetail($user->id, $idHeader, $m['idItem'], $m['idAkunPersediaan']);

        // Tanpa akun_default['ppn masukan'] -> fungsi kembalikan pesan peringatan.
        $this->actingAs($user)->get('/pembeliantunai/jurnal/'.$idHeader)
            ->assertRedirect('pembeliantunai')
            ->assertSessionHas('success', 'Akun PPN Masukan Belum Diisi');

        $this->assertDatabaseMissing('jurnal_header', [
            'id_transaksi'    => $idHeader,
            'jenis_transaksi' => 'pembelian tunai',
        ]);
    }

    public function test_jurnal_creates_balanced_entries_when_akun_default_present(): void
    {
        $user = $this->makeUser();
        $m = $this->bootMasterData($user->id);
        $idHeader = $this->seedHeader($user->id, $m);
        $this->seedDetail($user->id, $idHeader, $m['idItem'], $m['idAkunPersediaan'], kuantitas: 10, base: 5000, ppn: 550);

        // Seed mapping akun PPN masukan yang dibutuhkan fungsi jurnal.
        $this->makeAkunDefault('ppn masukan', $this->makeAkun($user->id), $user->id);

        $this->actingAs($user)->get('/pembeliantunai/jurnal/'.$idHeader)
            ->assertRedirect('pembeliantunai')
            ->assertSessionHas('success', 'Jurnal berhasil dibuat');

        $jurnal = DB::table('jurnal_header')
            ->where('id_transaksi', $idHeader)
            ->where('jenis_transaksi', 'pembelian tunai')
            ->first();
        $this->assertNotNull($jurnal, 'jurnal_header harus dibuat');

        $details = DB::table('jurnal_detail')
            ->where('id_jurnal_header', $jurnal->id_jurnal_header)->get();

        // Minimal 3 baris: persediaan (debet), ppn masukan (debet), kas (kredit).
        $this->assertGreaterThanOrEqual(3, $details->count());

        // Partida ganda harus seimbang: total debet == total kredit.
        $totalDebet = (float) $details->sum('debet');
        $totalKredit = (float) $details->sum('kredit');
        $this->assertEqualsWithDelta($totalDebet, $totalKredit, 0.01, 'Jurnal harus balance');

        // Nilai yang diharapkan: (10*5000) + (10*550) = 55.500 di kedua sisi.
        $this->assertEqualsWithDelta(55500, $totalKredit, 0.01);
    }

    public function test_guest_cannot_access_pembelian_tunai(): void
    {
        $this->get('/pembeliantunai')->assertRedirect('/login');
    }

    // ---- helper lokal (insert langsung untuk mengisolasi bagian yang diuji) ----

    private function seedHeader(int $userId, array $m): int
    {
        return DB::table('pembelian_tunai_header')->insertGetId([
            'no_pembelian_tunai'        => 'PB'.fake()->unique()->numberBetween(1000, 9999),
            'tanggal_pembelian_tunai'   => '2024-01-15',
            'keterangan'                => 'seed',
            'id_supplier'               => $m['idSupplier'],
            'id_kas'                    => $m['idKas'],
            'no_faktur_pembelian_tunai' => 'FK'.fake()->unique()->numberBetween(1000, 9999),
            'created_at'                => now(),
            'user_id_created'           => $userId,
        ], 'id_pembelian_tunai_header');
    }

    private function seedDetail(
        int $userId, int $idHeader, int $idItem, int $idAkunPersediaan,
        float $kuantitas = 10, float $base = 5000, float $ppn = 0
    ): int {
        // Pastikan item menunjuk akun persediaan (dipakai fungsi jurnal).
        DB::table('item')->where('id_item', $idItem)
            ->update(['id_akun_persediaan' => $idAkunPersediaan]);

        return DB::table('pembelian_tunai_detail')->insertGetId([
            'id_pembelian_tunai_header' => $idHeader,
            'id_item'                   => $idItem,
            'kuantitas'                 => $kuantitas,
            'base_price'                => $base,
            'ppn'                       => $ppn,
            'created_at'                => now(),
            'user_id_created'           => $userId,
        ], 'id_pembelian_tunai_detail');
    }
}
