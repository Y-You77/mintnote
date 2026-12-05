<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

/** Verify login/logout session rotation and invalidation, not just rendering. */
// 【セキュリティ】ログイン・ログアウト時のセッション更新とCookie設定。
class SessionSecurityTest extends TestCase
{
    use RefreshDatabase;

    // ログイン時にセッションIDが再生成される。
    public function test_login_rotates_session_identifier(): void
    {
        $user = User::factory()->create(['email' => 'signin@example.test', 'password' => Hash::make('strong-password')]);
        Session::start();
        $originalId = Session::getId();
        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'strong-password'])
            ->assertRedirect(route('words.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($originalId, Session::getId(), 'Session ID must rotate on login.');
    }

    // 新規登録後にセッションIDが再生成される。
    public function test_registration_rotates_session_identifier(): void
    {
        Session::start();
        $originalId = Session::getId();
        $this->post(route('register.store'), [
            'name' => 'User', 'email' => 'new@example.test',
            'password' => 'safe-password-123', 'password_confirmation' => 'safe-password-123',
        ])->assertRedirect(route('words.index'));
        $this->assertAuthenticated();
        $this->assertNotSame($originalId, Session::getId(), 'Session ID must rotate on registration.');
    }

    // ログアウトで認証情報と古いトークンが無効になる。
    public function test_logout_clears_auth_and_previous_session_values_and_rotates_token(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->withSession(['sensitive-marker' => 'secret']);
        $beforeId = Session::getId();
        $beforeToken = Session::token();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotSame($beforeId, Session::getId());
        $this->assertNotSame($beforeToken, Session::token());
        $this->assertNull(Session::get('sensitive-marker'));
        $this->get(route('words.index'))->assertRedirect(route('login'));
    }

    // セッションCookieの安全属性の設定を確認する。
    public function test_cookie_security_configuration_is_present(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
        $this->assertSame('/', config('session.path'));
        // HTTPS secure flag is an environment-specific deployment check, not asserted locally.
    }
}
