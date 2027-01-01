<?php

namespace Tests\Feature\MasterData;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — CRUD Pekerja/Jenis Upah (PekerjaController).
 *
 * Hanya nama_pekerja yang divalidasi required; akun biaya/utang upah opsional.
 * Mengunci perilaku Laravel 10.
 */
class PekerjaCrudTest extends BusinessTestCase
{
    use SeedsMasterData;

    public function test_index_lists_pekerja(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/pekerja')
            ->assertOk()
            ->assertViewHas('title', 'Jenis Upah');
    }

    public function test_store_creates_pekerja(): void
    {
        $user = $this->makeUser();
        $idBiaya = $this->makeAkun($user->id);
        $idUtang = $this->makeAkun($user->id);

        $this->actingAs($user)->post('/pekerja/store', [
            'nama_pekerja'       => 'Tukang Anyam',
            'id_akun_biaya_upah' => $idBiaya,
            'id_akun_utang_upah' => $idUtang,
        ])->assertRedirect(route('pekerja'));

        $row = DB::table('pekerja')->where('nama_pekerja', 'Tukang Anyam')->first();
        $this->assertNotNull($row);
        $this->assertSame($user->id, (int) $row->user_id_created);
    }

    public function test_store_requires_nama_pekerja(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/pekerja/create')
            ->post('/pekerja/store', [])
            ->assertSessionHasErrors('nama_pekerja')
            ->assertRedirect('/pekerja/create');
    }

    public function test_update_changes_pekerja(): void
    {
        $user = $this->makeUser();
        $idPekerja = $this->makePekerja($user->id, ['nama_pekerja' => 'Nama Lama']);

        $this->actingAs($user)->post('/pekerja/update', [
            'id_pekerja'      => $idPekerja,
            'nama_pekerja'    => 'Nama Baru',
            'alamat_pekerja'  => 'Alamat Baru',
            'no_telp_pekerja' => '0899',
        ])->assertRedirect(route('pekerja'));

        $row = DB::table('pekerja')->where('id_pekerja', $idPekerja)->first();
        $this->assertSame('Nama Baru', $row->nama_pekerja);
        $this->assertSame($user->id, (int) $row->user_id_updated);
    }

    public function test_destroy_deletes_pekerja(): void
    {
        $user = $this->makeUser();
        $idPekerja = $this->makePekerja($user->id);

        $this->actingAs($user)->get("/pekerja/destroy/{$idPekerja}")
            ->assertRedirect(route('pekerja'));

        $this->assertDatabaseMissing('pekerja', ['id_pekerja' => $idPekerja]);
    }

    public function test_guest_cannot_access_pekerja(): void
    {
        $this->get('/pekerja')->assertRedirect('/login');
    }
}
