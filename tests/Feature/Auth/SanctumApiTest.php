<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Safety-net Fase 2 — Proteksi API Sanctum.
 *
 * routes/api.php mendefinisikan GET /api/user di belakang auth:sanctum.
 * Ini titik sentuh langsung dengan Sanctum, jadi test ini menjadi regресsion
 * guard saat upgrade Sanctum 3 -> 4 bersamaan dengan Laravel 11.
 */
class SanctumApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_to_api_user_is_rejected(): void
    {
        $this->getJson('/api/user')->assertUnauthorized(); // 401
    }

    public function test_authenticated_token_can_access_api_user(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $this->getJson('/api/user')
            ->assertOk()
            ->assertJson(['id' => $user->id, 'email' => $user->email]);
    }
}
