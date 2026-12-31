<?php

namespace Tests\Feature\MasterData;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — CRUD Item (ItemsController).
 *
 * store() memanggil stored function kode_item(jenis_item) yang menghasilkan
 * prefix per jenis: Bahan Baku -> BB###, Barang Dalam Proses -> BD###,
 * Barang Jadi -> BJ###, Bahan Penolong -> BP###. Hanya nama_item yang divalidasi
 * required. Test mengunci perilaku Laravel 10.
 */
class ItemCrudTest extends BusinessTestCase
{
    use SeedsMasterData;

    public function test_index_lists_item(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/item')
            ->assertOk()
            ->assertViewHas('title', 'item');
    }

    public function test_store_creates_item_with_kode_from_stored_function(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->post('/item/store', [
            'nama_item'  => 'Rotan Mentah',
            'satuan'     => 'kg',
            'jenis_item' => 'Bahan Baku',
        ])->assertRedirect(route('item'));

        $row = DB::table('item')->where('nama_item', 'Rotan Mentah')->first();
        $this->assertNotNull($row);
        // kode_item untuk 'Bahan Baku' berawalan 'BB' + 3 digit.
        $this->assertMatchesRegularExpression('/^BB\d{3}$/', $row->kode_item);
        $this->assertSame($user->id, (int) $row->user_id_created);
    }

    public function test_store_generates_prefix_bj_for_barang_jadi(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->post('/item/store', [
            'nama_item'  => 'Kursi Rotan',
            'satuan'     => 'pcs',
            'jenis_item' => 'Barang Jadi',
        ])->assertRedirect(route('item'));

        $row = DB::table('item')->where('nama_item', 'Kursi Rotan')->first();
        $this->assertMatchesRegularExpression('/^BJ\d{3}$/', $row->kode_item);
    }

    public function test_store_requires_nama_item(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/item/create')
            ->post('/item/store', ['jenis_item' => 'Bahan Baku'])
            ->assertSessionHasErrors('nama_item')
            ->assertRedirect('/item/create');
    }

    public function test_update_changes_item(): void
    {
        $user = $this->makeUser();
        $idItem = $this->makeItem($user->id, ['nama_item' => 'Nama Lama', 'jenis_item' => 'Bahan Baku']);

        $this->actingAs($user)->post('/item/update', [
            'id_item'    => $idItem,
            'nama_item'  => 'Nama Baru',
            'satuan'     => 'box',
            'jenis_item' => 'Bahan Baku',
        ])->assertRedirect(route('item'));

        $row = DB::table('item')->where('id_item', $idItem)->first();
        $this->assertSame('Nama Baru', $row->nama_item);
        $this->assertSame('box', $row->satuan);
        $this->assertSame($user->id, (int) $row->user_id_updated);
    }

    public function test_destroy_deletes_item(): void
    {
        $user = $this->makeUser();
        $idItem = $this->makeItem($user->id);

        $this->actingAs($user)->get("/item/destroy/{$idItem}")
            ->assertRedirect(route('item'));

        $this->assertDatabaseMissing('item', ['id_item' => $idItem]);
    }

    public function test_guest_cannot_access_item(): void
    {
        $this->get('/item')->assertRedirect('/login');
    }
}
