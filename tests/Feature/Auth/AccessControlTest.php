<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Safety-net Fase 2 — Otorisasi & proteksi middleware.
 *
 * Fokus: memastikan perilaku auth/guest/verified yang SUDAH ADA di Laravel 10
 * tidak berubah setelah upgrade ke Laravel 11. Test ini sengaja TIDAK menyentuh
 * tabel bisnis (akun, pelanggan, dll.) sehingga bisa berjalan di SQLite in-memory
 * tanpa dump skema PostgreSQL.
 *
 * Catatan: route bisnis (mis. /pelanggan, /akun) berada di belakang middleware
 * 'auth'. Di sini kita hanya memverifikasi KONTRAK PROTEKSI-nya (guest ditolak),
 * bukan isi datanya — pengujian konten CRUD menunggu schema dump.
 */
class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_verified_user_can_open_dashboard(): void
    {
        $user = User::factory()->create(); // factory set email_verified_at = now()

        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_unverified_user_is_redirected_from_verified_route(): void
    {
        $user = User::factory()->unverified()->create();

        // Route /dashboard memakai middleware ['auth','verified'].
        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('verification.notice'));
    }

    public function test_root_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect('login');
    }

    /**
     * @dataProvider guestProtectedRoutes
     */
    public function test_guest_cannot_access_protected_business_routes(string $uri): void
    {
        $this->get($uri)->assertRedirect('/login');
    }

    public static function guestProtectedRoutes(): array
    {
        // Sampel route bisnis GET yang hanya butuh middleware 'auth'
        // (tanpa parameter dinamis), untuk memverifikasi gerbang proteksi.
        return [
            'profile' => ['/profile'],
            'akun'    => ['/akun'],
            'aset'    => ['/aset'],
        ];
    }
}
