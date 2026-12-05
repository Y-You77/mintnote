<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Invalid types, bounds, unauthorized selections, duplicates and malformed query parameters. */
// 【セキュリティ】不正な形式・範囲・IDを入力しても安全に拒否する。
class InputValidationTest extends TestCase
{
    use RefreshDatabase;

    // 単語の作成・更新で不正な形式や長さを拒否する。
    public function test_word_creation_and_update_reject_invalid_values(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $cases = [
            ['term' => ''], ['term' => str_repeat('x', 201)], ['term' => ['array']],
            ['term' => 'valid', 'meaning' => ['array']],
            ['term' => 'valid', 'meaning' => str_repeat('m', 10001)],
            ['term' => 'valid', 'example' => str_repeat('e', 5001)],
            ['term' => 'valid', 'memo' => str_repeat('m', 5001)],
            ['term' => 'valid', 'mastery' => 4],
            ['term' => 'valid', 'field_id' => -1],
            ['term' => 'valid', 'unit_id' => -1],
        ];
        foreach ($cases as $case) {
            $this->post(route('words.store'), $case)->assertSessionHasErrors();
        }
        $this->assertDatabaseCount('words', 0);
        $word = $user->words()->create(['term' => 'original', 'mastery' => 1]);
        $this->put(route('words.update', $word), ['term' => ['array']])->assertSessionHasErrors('term');
        $this->assertDatabaseHas('words', ['id' => $word->id, 'term' => 'original']);
        foreach ([0, 4, 'abc', ['3']] as $value) {
            $this->patch(route('words.mastery', $word), ['mastery' => $value])->assertSessionHasErrors('mastery');
        }
        $this->assertDatabaseHas('words', ['id' => $word->id, 'mastery' => 1]);
    }

    // 分野・単元の重複や不正な入力を拒否する。
    public function test_field_and_unit_validation_and_duplicate_constraints(): void
    {
        $user = User::factory()->create();
        $field = $user->fields()->create(['name' => 'A', 'color' => 'mint']);
        $unit = $user->units()->create(['name' => 'Chapter', 'field_id' => $field->id]);
        $this->actingAs($user);
        foreach ([
            ['name' => ''], ['name' => str_repeat('x', 81), 'color' => 'mint'],
            ['name' => 'new', 'color' => 'unknown'], ['name' => 'A', 'color' => 'mint'],
        ] as $bad) {
            $this->post(route('fields.store'), $bad)->assertSessionHasErrors();
        }
        $this->put(route('fields.update', $field), ['name' => 'A', 'color' => 'invalid'])
            ->assertSessionHasErrors('color');
        foreach ([
            ['name' => 'abc', 'field_id' => 999999],
            ['name' => '', 'field_id' => $field->id],
            ['name' => str_repeat('x', 101), 'field_id' => $field->id],
            ['name' => 'Chapter', 'field_id' => $field->id],
        ] as $bad) {
            $this->post(route('units.store'), $bad)->assertSessionHasErrors();
        }
        $this->put(route('units.update', $unit), ['name' => ''])->assertSessionHasErrors('name');
        $this->assertDatabaseHas('units', ['id' => $unit->id, 'name' => 'Chapter']);
    }

    // 検索パラメータに配列や不正な型を渡しても処理できる。
    public function test_search_rejects_array_values_and_unsafe_filter_types(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        foreach (['q', 'field', 'unit', 'mastery', 'sort', 'missing', 'page'] as $parameter) {
            $this->get(route('words.index', [$parameter => ['array']]))->assertSessionHasErrors($parameter);
        }
        $this->get(route('words.index', ['q' => str_repeat('a', 201)]))->assertSessionHasErrors('q');
        $this->get(route('words.index', ['sort' => 'created_at DESC; DELETE FROM words']))->assertSessionHasErrors('sort');
        $this->get(route('words.index', ['page' => -2]))->assertSessionHasErrors('page');
    }

    // 認証情報やURLのIDに不正な形式を指定して拒否される。
    public function test_registration_login_and_route_identifiers_reject_invalid_formats(): void
    {
        $this->post(route('register.store'), [
            'name' => ['array'], 'email' => 'not-email', 'password' => 'short', 'password_confirmation' => 'short',
        ])->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post(route('login.attempt'), ['email' => ['array'], 'password' => ['array']])
            ->assertSessionHasErrors(['email', 'password']);
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->get('/words/abc')->assertNotFound();
        $this->put('/fields/abc', ['name' => 'new', 'color' => 'mint'])->assertNotFound();
        $this->delete('/units/-1')->assertNotFound();
    }
}
