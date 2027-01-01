<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Smoke test entry point. Route '/' pada aplikasi ini melakukan redirect ke
 * halaman login (lihat routes/web.php), BUKAN mengembalikan 200. Test bawaan
 * Laravel semula mengharapkan 200 dan akan gagal di aplikasi ini; diperbaiki
 * agar baseline mencerminkan perilaku nyata Laravel 10.
 */
class ExampleTest extends TestCase
{
    public function test_root_redirects_guest_to_login(): void
    {
        $this->get('/')->assertRedirect('login');
    }

    public function test_login_page_is_reachable(): void
    {
        $this->get('/login')->assertOk();
    }
}
