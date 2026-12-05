<?php

namespace Tests\Feature\Security;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

/** Verify /login and /register separately (throttle:10,1) rather than inferring from config alone. */
// 【セキュリティ】ログイン・登録の連続試行回数を制限する。
class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    // ログインを連続試行するとレート制限が働く。
    public function test_login_attempts_are_limited_after_ten_requests(): void
    {
        // Route-level limiter applies regardless of whether credentials are valid.
        for ($i = 0; $i < 10; $i++) {
            $this->post(route('login.attempt'), [
                'email' => 'unknown@example.test', 'password' => 'bad-password',
            ])->assertSessionHasErrors('email');
        }
        $this->post(route('login.attempt'), [
            'email' => 'unknown@example.test', 'password' => 'bad-password',
        ])->assertStatus(429);
    }

    // 新規登録の連続試行もレート制限が働く。
    public function test_registration_attempts_are_limited_after_ten_requests(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post(route('register.store'), [
                'name' => '', 'email' => '', 'password' => '', 'password_confirmation' => '',
            ])->assertSessionHasErrors('name');
        }
        $this->post(route('register.store'), [
            'name' => '', 'email' => '', 'password' => '', 'password_confirmation' => '',
        ])->assertStatus(429);
    }
}
