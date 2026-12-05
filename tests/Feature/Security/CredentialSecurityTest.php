<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/** Hashing, password validation, safe identity serialization and failed-auth behavior. */
// 【セキュリティ】パスワード保存形式、登録入力、認証エラーの扱い。
class CredentialSecurityTest extends TestCase
{
    use RefreshDatabase;

    // 保存されたパスワードがハッシュで、配列変換時に隠れることを確認する。
    public function test_password_is_hashed_and_hidden_from_serialized_user(): void
    {
        $password = 'sample-passphrase-123';
        $this->post(route('register.store'), [
            'name' => 'Learner', 'email' => 'learner@example.test',
            'password' => $password, 'password_confirmation' => $password,
        ])->assertRedirect(route('words.index'));
        $user = User::where('email', 'learner@example.test')->firstOrFail();
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }

    // 弱いパスワード、確認不一致、重複登録を拒否する。
    public function test_registration_rejects_weak_unconfirmed_and_duplicate_passwords(): void
    {
        User::factory()->create(['email' => 'exists@example.test']);
        $data = ['name' => 'User', 'email' => 'new@example.test'];
        $this->post(route('register.store'), $data + [
            'password' => 'short', 'password_confirmation' => 'short',
        ])->assertSessionHasErrors('password');
        $this->post(route('register.store'), $data + [
            'password' => 'sufficient-passphrase', 'password_confirmation' => 'different-value',
        ])->assertSessionHasErrors('password');
        $this->post(route('register.store'), [
            'name' => 'User', 'email' => 'exists@example.test',
            'password' => 'sufficient-passphrase', 'password_confirmation' => 'sufficient-passphrase',
        ])->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => 'new@example.test']);
    }

    // 誤った認証情報を拒否し、機密情報を表示しない。
    public function test_wrong_credentials_are_rejected_without_revealing_password_or_account_details(): void
    {
        $user = User::factory()->create(['email' => 'known@example.test']);
        $bad = ['email' => $user->email, 'password' => 'clearly-wrong-pass'];
        $this->post(route('login.attempt'), $bad)->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post(route('login.attempt'), ['email' => 'unknown@example.test', 'password' => 'clearly-wrong-pass'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
