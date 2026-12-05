<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Every protected HTTP route must refuse unauthenticated requests. */
// 【セキュリティ】認証が必要なすべてのルートで未ログイン操作を拒否する。
class AuthenticationAccessTest extends TestCase
{
    use RefreshDatabase;

    // ルートが追加された場合、認証テストの対象漏れを検出する。
    public function test_private_route_inventory_has_no_untested_new_endpoint(): void
    {
        $covered = [
            'logout', 'words.index', 'words.create', 'words.store', 'words.show',
            'words.update', 'words.mastery', 'words.destroy', 'fields.index',
            'fields.store', 'fields.update', 'fields.destroy',
            'units.store', 'units.update', 'units.destroy', 'study.index',
        ];
        $actual = [];
        foreach (\Illuminate\Support\Facades\Route::getRoutes() as $route) {
            if (in_array('auth', $route->gatherMiddleware(), true)) {
                $actual[] = $route->getName();
            }
        }
        sort($covered);
        sort($actual);
        $this->assertSame($covered, $actual, 'An auth-protected route was added/removed: review the security tests.');
    }

    // 未ログイン時に保護対象のGET画面を閲覧できないことを確認する。
    public function test_all_protected_get_routes_redirect_guests(): void
    {
        $owner = User::factory()->create();
        $word = $owner->words()->create(['term' => 'PRIVATE', 'mastery' => 1]);
        foreach (['words.index', 'words.create', 'fields.index', 'study.index'] as $name) {
            $this->get(route($name))->assertRedirect(route('login'));
        }
        $this->get(route('words.show', $word))->assertRedirect(route('login'));
        $this->get('/')->assertRedirect('/words'); // Root redirect is public, words itself is guarded.
    }

    // 未ログインでPOST等を送ってもDBが変更されないことを確認する。
    public function test_all_protected_writing_routes_reject_guests_without_mutation(): void
    {
        $owner = User::factory()->create();
        $field = $owner->fields()->create(['name' => 'OWN', 'color' => 'mint']);
        $unit = $owner->units()->create(['name' => 'UNIT', 'field_id' => $field->id]);
        $word = $owner->words()->create(['term' => 'PRIVATE', 'field_id' => $field->id, 'unit_id' => $unit->id, 'mastery' => 1]);
        $writes = [
            ['POST', route('logout'), []],
            ['POST', route('words.store'), ['term' => 'ILLEGAL']],
            ['PUT', route('words.update', $word), ['term' => 'ILLEGAL']],
            ['PATCH', route('words.mastery', $word), ['mastery' => 3]],
            ['DELETE', route('words.destroy', $word), []],
            ['POST', route('fields.store'), ['name' => 'ILLEGAL', 'color' => 'mint']],
            ['PUT', route('fields.update', $field), ['name' => 'ILLEGAL', 'color' => 'mint']],
            ['DELETE', route('fields.destroy', $field), []],
            ['POST', route('units.store'), ['name' => 'ILLEGAL', 'field_id' => $field->id]],
            ['PUT', route('units.update', $unit), ['name' => 'ILLEGAL']],
            ['DELETE', route('units.destroy', $unit), []],
        ];
        foreach ($writes as [$method, $uri, $payload]) {
            $this->call($method, $uri, $payload)->assertRedirect(route('login'));
        }
        $this->assertDatabaseHas('words', ['id' => $word->id, 'term' => 'PRIVATE', 'mastery' => 1]);
        $this->assertDatabaseHas('fields', ['id' => $field->id, 'name' => 'OWN']);
        $this->assertDatabaseHas('units', ['id' => $unit->id, 'name' => 'UNIT']);
        $this->assertDatabaseMissing('words', ['term' => 'ILLEGAL']);
    }

    // ログイン中はゲスト用の登録・ログイン画面へ戻さない。
    public function test_authenticated_users_do_not_reenter_guest_login_and_registration_pages(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('login'))->assertRedirect(route('words.index'));
        $this->get(route('register'))->assertRedirect(route('words.index'));
        $this->post(route('register.store'), [
            'name' => 'Unwanted', 'email' => 'unwanted@example.test',
            'password' => 'strong-passphrase-123', 'password_confirmation' => 'strong-passphrase-123',
        ])->assertRedirect(route('words.index'));
        $this->assertDatabaseMissing('users', ['email' => 'unwanted@example.test']);
    }
}
