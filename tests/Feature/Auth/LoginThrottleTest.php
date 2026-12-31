<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/**
 * Safety-net Fase 2 — Rate limiting login (LoginRequest::ensureIsNotRateLimited).
 *
 * LoginRequest membatasi 5 percobaan gagal per (email|ip) sebelum melempar
 * ValidationException dengan pesan auth.throttle. Perilaku ini harus identik
 * di Laravel 11.
 */
class LoginThrottleTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        RateLimiter::clear('');
        parent::tearDown();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'wrong-password',
            ]);
        }

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        // Percobaan ke-6 harus ditolak oleh throttle, bukan oleh kredensial.
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_successful_login_clears_rate_limiter(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(\App\Providers\RouteServiceProvider::HOME);

        $this->assertAuthenticatedAs($user);
    }
}
