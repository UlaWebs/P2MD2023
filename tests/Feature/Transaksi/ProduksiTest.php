<?php

namespace Tests\Feature\Transaksi;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — Alur Produksi (ProduksiController).
 *
 * Alur: store() memanggil stored function produksi_bom() yang:
 *  - mengembalikan 'F|<pesan>' bila gagal (mis. BOM bahan baku belum diset /
 *    stok tidak cukup) -> controller redirect ke /produksi/create dgn warning;
 *  - mengembalikan 'T|<id>' bila sukses -> redirect ke /produksi/detail/<id>.
 * jurnal() memanggil jurnal_produksi().
 *
 * Test mengunci perilaku NYATA Laravel 10. Kasus "sukses penuh" (dengan BOM +
 * stok memadai) melibatkan banyak stored function berantai dan disiapkan di
 * tahap lanjutan; di sini kita kunci guard BOM dan jalur jurnal kosong.
 */
class ProduksiTest extends BusinessTestCase
{
    use SeedsMasterData;

    /** Buat item barang jadi sebagai output produksi. */
    private function makeBarangJadi(int $userId): int
    {
        return $this->makeItem($userId, [
            'jenis_item' => 'Barang Jadi',
            'kode_item'  => 'BJ'.fake()->unique()->numberBetween(100, 999),
        ]);
    }

    public function test_index_lists_produksi(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/produksi')
            ->assertOk()
            ->assertViewHas('title', 'Produksi');
    }

    public function test_store_without_bom_is_rejected_by_stored_function(): void
    {
        $user = $this->makeUser();
        $idOutput = $this->makeBarangJadi($user->id);

        // Tanpa data BOM (bom_bbb) untuk item output, produksi_bom() mengembalikan
        // 'F|Data B.O.M bahan baku dari barang ini belum diset' -> redirect ke create.
        $response = $this->actingAs($user)->post('/produksi/store', [
            'tgl_produksi'   => '2024-03-10',
            'keterangan'     => 'Produksi kursi',
            'id_item_output' => $idOutput,
            'kuantitas'      => 5,
        ]);

        $response->assertRedirect('/produksi/create');
        $response->assertSessionHas('warning');

        // Tidak ada header produksi yang terbentuk.
        $this->assertDatabaseMissing('produksi_header', ['keterangan' => 'Produksi kursi']);
    }

    public function test_store_requires_mandatory_fields(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/produksi/create')
            ->post('/produksi/store', [])
            ->assertSessionHasErrors(['tgl_produksi', 'keterangan', 'id_item_output', 'kuantitas']);
    }

    public function test_jurnal_on_empty_production_returns_data_tidak_ditemukan(): void
    {
        $user = $this->makeUser();

        // Header produksi tanpa detail output/bbb/bop/btk.
        $idHeader = DB::table('produksi_header')->insertGetId([
            'no_produksi'     => 'PR'.fake()->unique()->numberBetween(1000, 9999),
            'tgl_produksi'    => '2024-03-10',
            'status'          => 'Pending',
            'keterangan'      => 'kosong',
            'created_at'      => now(),
            'user_id_created' => $user->id,
        ], 'id_produksi_header');

        $this->actingAs($user)->get('/produksi/jurnal/'.$idHeader)
            ->assertRedirect('produksi')
            ->assertSessionHas('success', 'Data tidak ditemukan');

        $this->assertDatabaseMissing('jurnal_header', [
            'id_transaksi'    => $idHeader,
            'jenis_transaksi' => 'produksi',
        ]);
    }

    public function test_guest_cannot_access_produksi(): void
    {
        $this->get('/produksi')->assertRedirect('/login');
    }
}
