<?php

namespace Tests\Unit\Auth;

use App\Http\Requests\Auth\LoginRequest;
use PHPUnit\Framework\TestCase;

/**
 * Unit test murni (tanpa boot framework / tanpa DB) untuk LoginRequest.
 *
 * throttleKey() membentuk kunci rate limiter dari email (lowercase,
 * di-transliterasi) digabung IP. Perilaku ini dipakai saat login dan harus
 * stabil melewati upgrade Laravel 10 -> 11.
 */
class LoginRequestTest extends TestCase
{
    public function test_throttle_key_is_lowercased_email_and_ip(): void
    {
        $request = LoginRequest::create('/login', 'POST', [
            'email' => 'Admin@Example.COM',
        ], [], [], ['REMOTE_ADDR' => '203.0.113.9']);

        $this->assertSame('admin@example.com|203.0.113.9', $request->throttleKey());
    }

    public function test_validation_rules_require_email_and_password(): void
    {
        $rules = (new LoginRequest())->rules();

        $this->assertArrayHasKey('email', $rules);
        $this->assertArrayHasKey('password', $rules);
        $this->assertContains('required', $rules['email']);
        $this->assertContains('email', $rules['email']);
        $this->assertContains('required', $rules['password']);
    }

    public function test_request_is_authorized(): void
    {
        $this->assertTrue((new LoginRequest())->authorize());
    }
}
