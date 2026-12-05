<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** XSS: every user-editable value, every actual display context, and risky Blade/JS sinks. */
// 【セキュリティ】ユーザー入力をHTMLとして実行させず、表示先でエスケープする。
class XssTest extends TestCase
{
    use RefreshDatabase;

    private const HTML = '"><img src=x onerror=alert(1)>';
    private const TITLE = '</title><script>alert(1)</script>';

    private function assertHtmlEscaped($response, string $payload): void
    {
        $response->assertOk()->assertSee(e($payload), false)->assertDontSee($payload, false);
    }

    // 単語・意味・メモ・タイトル等でHTMLエスケープを確認する。
    public function test_word_text_is_escaped_in_list_detail_form_study_title_and_flash_message(): void
    {
        $user = User::factory()->create();
        $field = $user->fields()->create(['name' => '分類', 'color' => 'mint']);
        $unit = $user->units()->create(['name' => '単元', 'field_id' => $field->id]);
        $this->actingAs($user)->post(route('words.store'), [
            'term' => self::HTML, 'meaning' => self::HTML,
            'example' => self::HTML, 'memo' => self::HTML,
            'field_id' => $field->id, 'unit_id' => $unit->id,
        ])->assertRedirect();
        $word = $user->words()->firstOrFail();
        foreach (['words.index', 'study.index'] as $name) {
            $this->assertHtmlEscaped($this->get(route($name)), self::HTML);
        }
        $this->assertHtmlEscaped($this->get(route('words.show', $word)), self::HTML);

        // Explicit title-context break-out (not covered by an img-only payload).
        $this->put(route('words.update', $word), [
            'term' => self::TITLE, 'meaning' => 'meaning', 'mastery' => 1,
        ])->assertRedirect(route('words.show', $word));
        $details = $this->get(route('words.show', $word));
        $this->assertHtmlEscaped($details, self::TITLE);
        // タイトル文字列のエスケープ表現を限定せず、HTML上でtitleが壊れていないことを確認する。
        $html = $details->getContent();
        $this->assertSame(1, preg_match('~<title>(.*?)</title>~s', $html, $titleMatches));
        $this->assertSame(
            self::TITLE . ' · Mintnote',
            html_entity_decode($titleMatches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8')
        );
    }

    // 分野・単元の表示箇所でHTMLエスケープを確認する。
    public function test_field_and_unit_names_are_escaped_everywhere_they_are_shown(): void
    {
        $user = User::factory()->create();
        $field = $user->fields()->create(['name' => self::HTML, 'color' => 'mint']);
        $unit = $user->units()->create(['name' => self::HTML, 'field_id' => $field->id]);
        $word = $user->words()->create(['term' => 'TERM', 'meaning' => 'meaning', 'mastery' => 1, 'field_id' => $field->id, 'unit_id' => $unit->id]);
        $this->actingAs($user);
        foreach (['fields.index', 'words.index', 'words.create', 'study.index'] as $name) {
            $this->assertHtmlEscaped($this->get(route($name)), self::HTML);
        }
        $this->assertHtmlEscaped($this->get(route('words.show', $word)), self::HTML);
    }

    // ユーザー名と検索語の再表示を安全に扱う。
    public function test_profile_name_and_reflected_search_are_escaped(): void
    {
        $user = User::factory()->create(['name' => self::HTML]);
        $this->actingAs($user);
        $this->assertHtmlEscaped($this->get(route('words.index')), self::HTML);
        $this->assertHtmlEscaped($this->get(route('words.index', ['q' => self::HTML])), self::HTML);
    }

    // 入力エラー後の再表示と通知文のHTMLエスケープを確認する。
    public function test_reflected_old_input_and_status_messages_are_escaped(): void
    {
        $this->withSession(['_old_input' => ['email' => self::HTML, 'name' => self::HTML]])
            ->get(route('login'))->assertOk()->assertSee(e(self::HTML), false)->assertDontSee(self::HTML, false);
        $this->withSession(['_old_input' => ['email' => self::HTML, 'name' => self::HTML]])
            ->get(route('register'))->assertOk()->assertSee(e(self::HTML), false)->assertDontSee(self::HTML, false);
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->assertHtmlEscaped($this->withSession(['success' => self::HTML])->get(route('words.index')), self::HTML);
        $this->assertHtmlEscaped($this->withSession(['_old_input' => ['term' => self::HTML]])->get(route('words.create')), self::HTML);
    }

    // HTML生出力や危険なDOM書き換えの追加を検出する。
    public function test_dynamic_blade_and_javascript_avoid_unescaped_html_sinks(): void
    {
        $views = dirname(__DIR__, 3) . '/resources/views';
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($views));
        foreach ($iterator as $file) {
            if (!str_ends_with($file->getFilename(), '.blade.php')) continue;
            $source = (string) file_get_contents($file->getPathname());
            $this->assertStringNotContainsString('{!!', $source, $file->getPathname());
            $this->assertDoesNotMatchRegularExpression('/@section\s*\(\s*[\'\"]title[\'\"]\s*,\s*\$\w+/', $source, $file->getPathname());
            $this->assertDoesNotMatchRegularExpression('/<\?php\s+echo\s+/', $source, $file->getPathname());
        }
        $javascript = (string) file_get_contents(dirname(__DIR__, 3) . '/public/assets/app.js');
        $this->assertDoesNotMatchRegularExpression('/\.(?:innerHTML|outerHTML)\s*=|\.insertAdjacentHTML\s*\(|document\.write\s*\(/', $javascript);
    }
}
