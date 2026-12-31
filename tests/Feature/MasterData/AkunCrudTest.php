<?php

namespace Tests\Feature\MasterData;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — CRUD Akun (AkunController).
 *
 * kode_akun unik (validasi unique:akun,kode_akun). Mendokumentasikan perilaku
 * Laravel 10 apa adanya sebagai baseline sebelum upgrade.
 */
class AkunCrudTest extends BusinessTestCase
{
    use SeedsMasterData;

    public function test_index_lists_akun(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/akun')
            ->assertOk()
            ->assertViewHas('title', 'Akun');
    }

    public function test_store_creates_akun(): void
    {
        $user = $this->makeUser();
        $idJenis = $this->makeJenisAkun($user->id);

        $this->actingAs($user)->post('/akun/store', [
            'kode_akun'     => '1-9001',
            'nama_akun'     => 'Kas Besar',
            'id_jenis_akun' => $idJenis,
        ])->assertRedirect(route('akun'));

        $row = DB::table('akun')->where('kode_akun', '1-9001')->first();
        $this->assertNotNull($row);
        $this->assertSame('Kas Besar', $row->nama_akun);
        $this->assertSame($user->id, (int) $row->user_id_created);
    }

    public function test_store_rejects_duplicate_kode_akun(): void
    {
        $user = $this->makeUser();
        $idJenis = $this->makeJenisAkun($user->id);
        $this->makeAkun($user->id, ['kode_akun' => '1-9002', 'id_jenis_akun' => $idJenis]);

        $this->actingAs($user)
            ->from('/akun/create')
            ->post('/akun/store', [
                'kode_akun'     => '1-9002',
                'nama_akun'     => 'Duplikat',
                'id_jenis_akun' => $idJenis,
            ])
            ->assertSessionHasErrors('kode_akun')
            ->assertRedirect('/akun/create');
    }

    public function test_store_requires_mandatory_fields(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/akun/create')
            ->post('/akun/store', [])
            ->assertSessionHasErrors(['kode_akun', 'nama_akun', 'id_jenis_akun'])
            ->assertRedirect('/akun/create');
    }

    public function test_update_changes_akun(): void
    {
        $user = $this->makeUser();
        $idJenis = $this->makeJenisAkun($user->id);
        $idAkun = $this->makeAkun($user->id, ['kode_akun' => '1-9003', 'id_jenis_akun' => $idJenis]);

        $this->actingAs($user)->post('/akun/update', [
            'id_akun'       => $idAkun,
            'kode_akun'     => '1-9003',
            'nama_akun'     => 'Nama Diubah',
            'id_jenis_akun' => $idJenis,
        ])->assertRedirect(route('akun'));

        $row = DB::table('akun')->where('id_akun', $idAkun)->first();
        $this->assertSame('Nama Diubah', $row->nama_akun);
        $this->assertSame($user->id, (int) $row->user_id_updated);
    }

    public function test_destroy_deletes_akun(): void
    {
        $user = $this->makeUser();
        $idAkun = $this->makeAkun($user->id);

        $this->actingAs($user)->get("/akun/destroy/{$idAkun}")
            ->assertRedirect(route('akun'));

        $this->assertDatabaseMissing('akun', ['id_akun' => $idAkun]);
    }

    public function test_guest_cannot_access_akun(): void
    {
        $this->get('/akun')->assertRedirect('/login');
    }
}
