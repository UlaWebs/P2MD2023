<?php

namespace Tests\Feature\MasterData;

use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — CRUD Kas (KasController).
 *
 * Validasi: nama_kas & id_akun_kas required. Mengunci perilaku Laravel 10.
 */
class KasCrudTest extends BusinessTestCase
{
    use SeedsMasterData;

    public function test_index_lists_kas(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/kas')
            ->assertOk()
            ->assertViewHas('title', 'Kas');
    }

    public function test_store_creates_kas(): void
    {
        $user = $this->makeUser();
        $idAkunKas = $this->makeAkun($user->id);

        $this->actingAs($user)->post('/kas/store', [
            'nama_kas'    => 'Kas Kecil',
            'id_akun_kas' => $idAkunKas,
        ])->assertRedirect(route('kas'));

        $row = DB::table('kas')->where('nama_kas', 'Kas Kecil')->first();
        $this->assertNotNull($row);
        $this->assertSame($idAkunKas, (int) $row->id_akun_kas);
        $this->assertSame($user->id, (int) $row->user_id_created);
    }

    public function test_store_requires_mandatory_fields(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/kas/create')
            ->post('/kas/store', [])
            ->assertSessionHasErrors(['nama_kas', 'id_akun_kas'])
            ->assertRedirect('/kas/create');
    }

    public function test_update_changes_kas(): void
    {
        $user = $this->makeUser();
        $idKas = $this->makeKas($user->id);
        $idAkunBaru = $this->makeAkun($user->id);

        $this->actingAs($user)->post('/kas/update', [
            'id_kas'      => $idKas,
            'nama_kas'    => 'Kas Diubah',
            'id_akun_kas' => $idAkunBaru,
        ])->assertRedirect(route('kas'));

        $row = DB::table('kas')->where('id_kas', $idKas)->first();
        $this->assertSame('Kas Diubah', $row->nama_kas);
        $this->assertSame($idAkunBaru, (int) $row->id_akun_kas);
        $this->assertSame($user->id, (int) $row->user_id_updated);
    }

    public function test_destroy_deletes_kas(): void
    {
        $user = $this->makeUser();
        $idKas = $this->makeKas($user->id);

        $this->actingAs($user)->get("/kas/destroy/{$idKas}")
            ->assertRedirect(route('kas'));

        $this->assertDatabaseMissing('kas', ['id_kas' => $idKas]);
    }

    public function test_guest_cannot_access_kas(): void
    {
        $this->get('/kas')->assertRedirect('/login');
    }
}
