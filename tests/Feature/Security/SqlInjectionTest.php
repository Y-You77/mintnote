<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** SQLi: auth, search, all creation/update and URL identifiers. */
// 【セキュリティ】SQL風入力が命令として実行されず、ユーザーのデータ分離を破らない。
class SqlInjectionTest extends TestCase
{
    use RefreshDatabase;

    private const PAYLOAD = "' OR '1'='1' #";

    // SQL風の文字列でログインをすり抜けられないことを確認する。
    public function test_login_and_registration_input_does_not_bypass_authentication(): void
    {
        $user = User::factory()->create(['email' => 'safe@example.test']);
        $this->post(route('login.attempt'), ['email' => self::PAYLOAD, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Auth::attempt searches by email; a valid email with an SQL-looking password cannot log in.
        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => self::PAYLOAD])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        // Name is ordinary stored data; email injection is rejected by validation.
        $this->post(route('register.store'), [
            'name' => self::PAYLOAD, 'email' => 'safe2@example.test',
            'password' => 'safe-password-123', 'password_confirmation' => 'safe-password-123',
        ])->assertRedirect(route('words.index'));
        $this->assertDatabaseHas('users', ['name' => self::PAYLOAD]);
    }

    // 検索にSQL風文字列を渡しても他人の単語を取得しない。
    public function test_search_uses_bound_values_and_cannot_escape_user_scope(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $alice->words()->create(['term' => 'A-visible', 'mastery' => 1]);
        $bob->words()->create(['term' => 'B-private', 'mastery' => 1]);
        $queries = [];
        DB::listen(function ($event) use (&$queries) { $queries[] = ['sql' => $event->sql, 'bindings' => $event->bindings]; });
        $this->actingAs($alice)->get(route('words.index', ['q' => self::PAYLOAD]))
            ->assertOk()->assertDontSee('B-private')->assertDontSee('A-visible');
        $this->assertTrue((bool) array_filter($queries, function ($query) {
            return str_contains($query['sql'], '?')
                && !str_contains($query['sql'], self::PAYLOAD)
                && (bool) array_filter($query['bindings'], fn ($value) => is_string($value) && str_contains($value, self::PAYLOAD));
        }), 'The search must bind the input as data, not interpolate it into SQL.');
    }

    // 単語・分野・単元の登録と更新でSQL風入力をデータ扱いする。
    public function test_injection_strings_in_word_field_and_unit_create_update_are_plain_data(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('fields.store'), ['name' => self::PAYLOAD, 'color' => 'mint'])->assertRedirect();
        $field = $user->fields()->firstOrFail();
        $this->assertSame(self::PAYLOAD, $field->name);
        $this->put(route('fields.update', $field), ['name' => 'Renamed ' . self::PAYLOAD, 'color' => 'sky'])->assertRedirect();
        $this->post(route('units.store'), ['name' => self::PAYLOAD, 'field_id' => $field->id])->assertRedirect();
        $unit = $user->units()->firstOrFail();
        $this->put(route('units.update', $unit), ['name' => 'Updated ' . self::PAYLOAD])->assertRedirect();
        $this->post(route('words.store'), [
            'term' => self::PAYLOAD, 'meaning' => self::PAYLOAD, 'example' => self::PAYLOAD,
            'memo' => self::PAYLOAD, 'field_id' => $field->id, 'unit_id' => $unit->id,
        ])->assertRedirect();
        $word = $user->words()->firstOrFail();
        $this->assertSame(self::PAYLOAD, $word->term);
        $this->assertSame(self::PAYLOAD, $word->memo);
        $this->put(route('words.update', $word), ['term' => 'Updated ' . self::PAYLOAD, 'meaning' => self::PAYLOAD])->assertRedirect();
        $this->assertDatabaseHas('words', ['id' => $word->id, 'term' => 'Updated ' . self::PAYLOAD]);
    }

    // 検索条件やURLのIDにSQL構文を混ぜても条件が壊れない。
    public function test_sql_looking_query_parameters_and_route_ids_do_not_change_query_structure(): void
    {
        $user = User::factory()->create();
        $user->words()->create(['term' => 'SAFE', 'mastery' => 1]);
        $this->actingAs($user);
        foreach (['field' => 'field', 'unit' => 'unit', 'sort' => 'sort'] as $key => $_) {
            $this->get(route('words.index', [$key => self::PAYLOAD]))->assertSessionHasErrors($key);
        }
        $this->get('/words/' . rawurlencode(self::PAYLOAD))->assertNotFound();
        $this->get('/fields/' . rawurlencode(self::PAYLOAD))->assertNotFound();
        $this->get(route('words.index'))->assertOk()->assertSee('SAFE');
    }

    // 危険なSQL直接実行APIが追加されていないか静的に点検する。
    public function test_sql_execution_sinks_remain_in_safe_eloquent_path(): void
    {
        $root = dirname(__DIR__, 3) . '/app/Http';
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root));
        foreach ($iterator as $file) {
            if ($file->getExtension() !== 'php') continue;
            $source = (string) file_get_contents($file->getPathname());
            // Static regression guard; inspect any newly introduced raw query intentionally.
            $this->assertDoesNotMatchRegularExpression(
                '/(?:->(?:whereRaw|havingRaw|orderByRaw|selectRaw|groupByRaw|fromRaw|joinRaw|orWhereRaw)|DB::(?:raw|statement|unprepared|select|insert|update|delete))\s*\(/',
                $source,
                $file->getPathname()
            );
        }
    }
}
