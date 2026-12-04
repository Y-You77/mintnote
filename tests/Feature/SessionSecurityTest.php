<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SessionSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_stores_a_hash_and_hides_it_from_json(): void
    {
        // 登録フォームからテスト専用のユーザーを作成する。
        $password = 'sample-passphrase-123';
        $this->post(route('register.store'), [
            'name' => 'テスト用学習者',
            'email' => 'reader@example.test',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertRedirect(route('words.index'));

        // DBの値でパスワードを照合でき、シリアライズ時には非表示になることを確かめる。
        $user = User::where('email', 'reader@example.test')->firstOrFail();
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertArrayNotHasKey('password', $user->toArray());
    }

    public function test_guest_is_redirected_from_each_private_page(): void
    {
        // 一覧・登録・分類管理・復習の各画面で、未ログイン時の移動先を確かめる。
        foreach (['words.index', 'words.create', 'fields.index', 'study.index'] as $page) {
            $this->get(route($page))->assertRedirect(route('login'));
        }
    }
}
