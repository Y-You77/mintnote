<?php

namespace Tests\Feature\Functional;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// 【機能】アカウント登録・ログアウト・再ログインの一連の流れ。
class AuthenticationFlowTest extends TestCase
{
    use RefreshDatabase;

    // 登録→ログアウト→ログインの基本操作を確認する。
    public function test_register_logout_and_login_work_normally(): void
    {
        $this->post(route('register.store'), [
            'name' => '学習者', 'email' => 'learner@example.test',
            'password' => 'strong-password123', 'password_confirmation' => 'strong-password123',
        ])->assertRedirect(route('words.index'));
        $this->assertAuthenticated();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->post(route('login.attempt'), [
            'email' => 'learner@example.test', 'password' => 'strong-password123',
        ])->assertRedirect(route('words.index'));
        $this->assertAuthenticated();
    }
}
