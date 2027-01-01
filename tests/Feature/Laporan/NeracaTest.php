<?php

namespace Tests\Feature\Laporan;

use Tests\BusinessTestCase;
use Tests\Concerns\SeedsMasterData;

/**
 * Safety-net Tier B — Laporan Neraca (NeracaController).
 *
 * index() form; show() memvalidasi tgl lalu memanggil stored function
 * neraca_aktiva/kewajiban/modal/labarugi dan merender view. Test memastikan
 * laporan terbentuk (200) pada tanggal tertentu tanpa error.
 */
class NeracaTest extends BusinessTestCase
{
    use SeedsMasterData;

    public function test_index_shows_form(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/neraca')
            ->assertOk()
            ->assertViewHas('title', 'Laporan Neraca');
    }

    public function test_show_renders_report_for_date(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/neraca/show?tgl=2024-12-31')
            ->assertOk()
            ->assertViewHas('tgl', '2024-12-31')
            ->assertViewHas('activa')
            ->assertViewHas('kewajiban')
            ->assertViewHas('modal')
            ->assertViewHas('labarugi');
    }

    public function test_show_requires_date(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->from('/neraca')
            ->get('/neraca/show')
            ->assertSessionHasErrors('tgl');
    }

    public function test_guest_cannot_access_neraca(): void
    {
        $this->get('/neraca')->assertRedirect('/login');
    }
}
