<?php

namespace Tests\Feature\MasterData;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — CRUD Supplier (SupplierController).
 *
 * jenis_supplier adalah enum PostgreSQL supplier_type:
 * 'Bahan Baku' | 'Bahan Penolong' | 'Bahan Baku dan Bahan Penolong'.
 * Validasi: nama_supplier, jenis_supplier, id_akun_hutang, id_akun_uang_muka_pembelian
 * semuanya required. Test mengunci perilaku Laravel 10.
 */
class SupplierCrudTest extends BusinessTestCase
{
    use SeedsMasterData;

    public function test_index_lists_supplier(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/supplier')
            ->assertOk()
            ->assertViewHas('title', 'Supplier');
    }

    public function test_store_creates_supplier(): void
    {
        $user = $this->makeUser();
        $idHutang = $this->makeAkun($user->id);
        $idUangMuka = $this->makeAkun($user->id);

        $this->actingAs($user)->post('/supplier/store', [
            'nama_supplier'               => 'PT Pemasok Rotan',
            'alamat_supplier'             => 'Jl. Rotan 10',
            'no_telp_supplier'            => '0811',
            'jenis_supplier'              => 'Bahan Baku',
            'id_akun_hutang'              => $idHutang,
            'id_akun_uang_muka_pembelian' => $idUangMuka,
        ])->assertRedirect(route('supplier'));

        $row = DB::table('supplier')->where('nama_supplier', 'PT Pemasok Rotan')->first();
        $this->assertNotNull($row);
        $this->assertSame('Bahan Baku', $row->jenis_supplier);
        $this->assertSame($user->id, (int) $row->user_id_created);
    }

    public function test_store_requires_mandatory_fields(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/supplier/create')
            ->post('/supplier/store', ['alamat_supplier' => 'tanpa field wajib'])
            ->assertSessionHasErrors([
                'nama_supplier', 'jenis_supplier', 'id_akun_hutang', 'id_akun_uang_muka_pembelian',
            ])
            ->assertRedirect('/supplier/create');
    }

    public function test_update_changes_supplier(): void
    {
        $user = $this->makeUser();
        $idSupplier = $this->makeSupplier($user->id, ['nama_supplier' => 'Nama Lama']);
        $idHutang = $this->makeAkun($user->id);
        $idUangMuka = $this->makeAkun($user->id);

        $this->actingAs($user)->post('/supplier/update', [
            'id_supplier'                 => $idSupplier,
            'nama_supplier'               => 'Nama Baru',
            'alamat_supplier'             => 'Alamat Baru',
            'no_telp_supplier'            => '0822',
            'jenis_supplier'              => 'Bahan Penolong',
            'id_akun_hutang'              => $idHutang,
            'id_akun_uang_muka_pembelian' => $idUangMuka,
        ])->assertRedirect(route('supplier'));

        $row = DB::table('supplier')->where('id_supplier', $idSupplier)->first();
        $this->assertSame('Nama Baru', $row->nama_supplier);
        $this->assertSame('Bahan Penolong', $row->jenis_supplier);
        $this->assertSame($user->id, (int) $row->user_id_updated);
    }

    public function test_destroy_deletes_supplier(): void
    {
        $user = $this->makeUser();
        $idSupplier = $this->makeSupplier($user->id);

        $this->actingAs($user)->get("/supplier/destroy/{$idSupplier}")
            ->assertRedirect(route('supplier'));

        $this->assertDatabaseMissing('supplier', ['id_supplier' => $idSupplier]);
    }

    public function test_guest_cannot_access_supplier(): void
    {
        $this->get('/supplier')->assertRedirect('/login');
    }
}
