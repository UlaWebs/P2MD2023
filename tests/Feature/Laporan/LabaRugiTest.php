<?php

namespace Tests\Feature\Laporan;

use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — Laporan Laba Rugi (LabarugiController).
 *
 * index() menampilkan form; show() memvalidasi tgl1 & tgl2 lalu memanggil
 * stored function laba_rugi_pendapatan/hpp/beban/pendapatan_lain dan merender
 * view. Test memastikan laporan tetap terbentuk (200) tanpa error pada rentang
 * tanggal kosong data; angka spesifik tidak di-assert karena bergantung data.
 */
class LabaRugiTest extends BusinessTestCase
{
    use SeedsMasterData;

    public function test_index_shows_form(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/labarugi')
            ->assertOk()
            ->assertViewHas('title', 'Laporan Laba Rugi');
    }

    public function test_show_renders_report_for_date_range(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/labarugi/show?tgl1=2024-01-01&tgl2=2024-12-31')
            ->assertOk()
            ->assertViewHas('tgl1', '2024-01-01')
            ->assertViewHas('tgl2', '2024-12-31')
            ->assertViewHas('pendapatan')
            ->assertViewHas('hpp')
            ->assertViewHas('beban');
    }

    public function test_show_requires_both_dates(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/labarugi')
            ->get('/labarugi/show')
            ->assertSessionHasErrors(['tgl1', 'tgl2']);
    }

    public function test_guest_cannot_access_labarugi(): void
    {
        $this->get('/labarugi')->assertRedirect('/login');
    }
}
