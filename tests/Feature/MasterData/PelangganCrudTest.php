<?php

namespace Tests\Feature\MasterData;

use App\Models\Akun;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\BusinessTestCase;

/**
 * Safety-net Tier B — CRUD master data Pelanggan (PelangganController).
 *
 * Alur ini menyentuh stored function PostgreSQL kode_pelanggan() saat store(),
 * sehingga wajib berjalan di PostgreSQL (lihat BusinessTestCase). Test mendokumentasikan
 * perilaku NYATA Laravel 10 agar menjadi pembanding setelah upgrade ke Laravel 11.
 * Tidak ada perbaikan bug di sini; quirk existing justru dikunci sebagai kontrak.
 */
class PelangganCrudTest extends BusinessTestCase
{
    private function actingUser(): User
    {
        // Dibuat di koneksi pgsql_testing (default sudah diarahkan ke sana).
        return User::factory()->create();
    }

    private function seedAkunPiutang(int $userId): int
    {
        // akun butuh id_jenis_akun (FK). Buat jenis_akun minimal lalu akun.
        $idJenis = DB::table('jenis_akun')->insertGetId([
            'nama_jenis_akun' => 'Aktiva Lancar',
            'created_at' => now(),
            'user_id_created' => $userId,
            'is_group' => false,
            'kode_tipe_akun' => 'AL',
            'posisi' => 'debit',
        ], 'id_jenis_akun');

        return DB::table('akun')->insertGetId([
            'kode_akun' => '1-1200',
            'nama_akun' => 'Piutang Usaha',
            'created_at' => now(),
            'user_id_created' => $userId,
            'id_jenis_akun' => $idJenis,
        ], 'id_akun');
    }

    public function test_index_lists_pelanggan_for_authenticated_user(): void
    {
        $user = $this->actingUser();

        $this->actingAs($user)->get('/pelanggan')
            ->assertOk()
            ->assertViewHas('title', 'Pelanggan');
    }

    public function test_store_creates_pelanggan_and_generates_kode_from_stored_function(): void
    {
        $user = $this->actingUser();
        $idAkun = $this->seedAkunPiutang($user->id);

        $response = $this->actingAs($user)->post('/pelanggan/store', [
            'nama_pelanggan'   => 'PT Uji Coba',
            'alamat_pelanggan' => 'Jl. Testing No. 1',
            'no_telp_pelanggan'=> '0811000000',
            'id_akun_piutang'  => $idAkun,
        ]);

        $response->assertRedirect(route('pelanggan'));
        $response->assertSessionHas('success');

        $row = DB::table('pelanggan')->where('nama_pelanggan', 'PT Uji Coba')->first();
        $this->assertNotNull($row, 'Pelanggan harus tersimpan');
        $this->assertSame($user->id, (int) $row->user_id_created);
        $this->assertSame($idAkun, (int) $row->id_akun_piutang);

        // kode_pelanggan() menghasilkan pola 'CST' + 4 karakter acak.
        $this->assertMatchesRegularExpression('/^CST.{4}$/', $row->kode_pelanggan);
    }

    public function test_store_requires_nama_and_akun_piutang(): void
    {
        $user = $this->actingUser();

        // Controller hanya memvalidasi nama_pelanggan & id_akun_piutang sebagai required.
        $this->actingAs($user)
            ->from('/pelanggan/create')
            ->post('/pelanggan/store', [
                'alamat_pelanggan' => 'tanpa nama & akun',
            ])
            ->assertSessionHasErrors(['nama_pelanggan', 'id_akun_piutang'])
            ->assertRedirect('/pelanggan/create');

        $this->assertDatabaseMissing('pelanggan', [
            'alamat_pelanggan' => 'tanpa nama & akun',
        ]);
    }

    public function test_update_changes_pelanggan_fields(): void
    {
        $user = $this->actingUser();
        $idAkun = $this->seedAkunPiutang($user->id);

        $idPelanggan = DB::table('pelanggan')->insertGetId([
            'nama_pelanggan'    => 'Nama Lama',
            'alamat_pelanggan'  => 'Alamat Lama',
            'no_telp_pelanggan' => '0800',
            'created_at'        => now(),
            'user_id_created'   => $user->id,
            'id_akun_piutang'   => $idAkun,
            'kode_pelanggan'    => 'CST0001',
        ], 'id_pelanggan');

        $this->actingAs($user)->post('/pelanggan/update', [
            'id_pelanggan'      => $idPelanggan,
            'nama_pelanggan'    => 'Nama Baru',
            'alamat_pelanggan'  => 'Alamat Baru',
            'no_telp_pelanggan' => '0822',
            'id_akun_piutang'   => $idAkun,
        ])->assertRedirect(route('pelanggan'));

        $row = DB::table('pelanggan')->where('id_pelanggan', $idPelanggan)->first();
        $this->assertSame('Nama Baru', $row->nama_pelanggan);
        $this->assertSame((int) $user->id, (int) $row->user_id_updated);
    }

    public function test_destroy_deletes_pelanggan(): void
    {
        $user = $this->actingUser();
        $idAkun = $this->seedAkunPiutang($user->id);

        $idPelanggan = DB::table('pelanggan')->insertGetId([
            'nama_pelanggan'   => 'Hapus Saya',
            'alamat_pelanggan' => 'Alamat',
            'created_at'       => now(),
            'user_id_created'  => $user->id,
            'id_akun_piutang'  => $idAkun,
            'kode_pelanggan'   => 'CST0002',
        ], 'id_pelanggan');

        $this->actingAs($user)->get("/pelanggan/destroy/{$idPelanggan}")
            ->assertRedirect(route('pelanggan'));

        $this->assertDatabaseMissing('pelanggan', ['id_pelanggan' => $idPelanggan]);
    }

    public function test_guest_cannot_access_pelanggan_routes(): void
    {
        $this->get('/pelanggan')->assertRedirect('/login');
    }
}
