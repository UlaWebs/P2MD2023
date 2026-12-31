<?php

namespace Tests\Feature\MasterData;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — CRUD Vendor (VendorController).
 *
 * PENTING — bug existing yang SENGAJA dikunci sebagai baseline (bukan untuk
 * diperbaiki pada fase upgrade):
 *
 *  1) update() & destroy() me-redirect ke route('vendor.index'), PADAHAL route
 *     bernama 'vendor.index' TIDAK terdaftar (yang ada hanya 'vendor',
 *     'vendor.create', 'vendor.store', 'vendor.update', 'vendor.edit').
 *     Akibatnya proses berakhir dengan RouteNotFoundException.
 *  2) route 'vendor.update' didefinisikan sebagai POST /vendor/update TANPA
 *     parameter {id}, sedangkan method update(Request, $id) mewajibkan argumen
 *     kedua. Controller dipanggil dengan 1 argumen -> ArgumentCountError (bahkan
 *     sebelum findOrFail sempat berjalan).
 *
 * Test ini mendokumentasikan kondisi NYATA di Laravel 10. Jika perilaku berubah
 * setelah upgrade (mis. exception jenis lain), test akan menyorotnya untuk ditinjau.
 * store() dan index() berfungsi normal.
 */
class VendorCrudTest extends BusinessTestCase
{
    use SeedsMasterData;

    public function test_index_lists_vendor(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/vendor')
            ->assertOk()
            ->assertViewHas('title', 'Vendor');
    }

    public function test_store_creates_vendor(): void
    {
        $user = $this->makeUser();
        $idHutang = $this->makeAkun($user->id);

        $this->actingAs($user)->post('/vendor/store', [
            'nama_vendor'    => 'CV Jasa Angkut',
            'alamat_vendor'  => 'Jl. Logistik 5',
            'no_telp_vendor' => '0812',
            'id_akun_hutang' => $idHutang,
        ])->assertRedirect(route('vendor'));

        $row = DB::table('vendor')->where('nama_vendor', 'CV Jasa Angkut')->first();
        $this->assertNotNull($row);
        $this->assertSame($user->id, (int) $row->user_id_created);
    }

    public function test_store_requires_mandatory_fields(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/vendor/create')
            ->post('/vendor/store', ['alamat_vendor' => 'x'])
            ->assertSessionHasErrors(['nama_vendor', 'id_akun_hutang'])
            ->assertRedirect('/vendor/create');
    }

    public function test_update_currently_fails_because_route_has_no_id_parameter(): void
    {
        $user = $this->makeUser();
        $this->makeVendor($user->id);

        // Baseline bug: route 'vendor.update' = POST /vendor/update TANPA {id},
        // sedangkan update(Request $request, $id) mewajibkan argumen kedua.
        // Laravel memanggil controller dengan 1 argumen saja, sehingga PHP melempar
        // ArgumentCountError LEBIH DULU, sebelum baris findOrFail($id) tercapai.
        // (Inilah perilaku NYATA di Laravel 10 yang dikunci sebagai baseline.)
        $this->withoutExceptionHandling();

        $this->expectException(\ArgumentCountError::class);

        $this->actingAs($user)->post('/vendor/update', [
            'nama_vendor'    => 'Harusnya Baru',
            'alamat_vendor'  => 'Alamat',
            'id_akun_hutang' => $this->makeAkun($user->id),
        ]);
    }

    public function test_destroy_redirect_target_route_is_missing(): void
    {
        $user = $this->makeUser();
        $idVendor = $this->makeVendor($user->id);

        // destroy() menghapus baris lalu redirect ke route('vendor.index') yang
        // tidak terdaftar -> RouteNotFoundException.
        $this->withoutExceptionHandling();
        $this->expectException(\Symfony\Component\Routing\Exception\RouteNotFoundException::class);

        $this->actingAs($user)->get("/vendor/destroy/{$idVendor}");
    }

    public function test_guest_cannot_access_vendor(): void
    {
        $this->get('/vendor')->assertRedirect('/login');
    }
}
