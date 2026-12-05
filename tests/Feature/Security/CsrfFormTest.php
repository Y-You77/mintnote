<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** CSRF form markup and route setup, NOT a simulated attack: Laravel disables CSRF in tests. */
// 【セキュリティ】フォームのトークンとCSRF関連ミドルウェアの設定を確認。実際の攻撃拒否は対象外。
class CsrfFormTest extends TestCase
{
    use RefreshDatabase;

    private function assertEveryPostFormHasToken(string $html): void
    {
        preg_match_all('~<form\b[^>]*>.*?</form>~si', $html, $forms);
        $postForms = 0;
        foreach ($forms[0] as $form) {
            if (!preg_match('/\bmethod\s*=\s*["\']POST["\']/i', $form)) continue;
            ++$postForms;
            $this->assertStringContainsString('name="_token"', $form);
        }
        $this->assertGreaterThan(0, $postForms, 'Expected at least one POST form on this screen.');
    }

    // HTML上のPOSTフォームにCSRFトークンがあるか確認する。
    public function test_every_post_form_in_guest_and_private_pages_contains_csrf_token(): void
    {
        foreach (['login', 'register'] as $page) {
            $this->assertEveryPostFormHasToken($this->get(route($page))->assertOk()->getContent());
        }
        $user = User::factory()->create();
        $field = $user->fields()->create(['name' => 'Field', 'color' => 'mint']);
        $user->units()->create(['name' => 'Unit', 'field_id' => $field->id]);
        $word = $user->words()->create(['term' => 'Word', 'mastery' => 1]);
        $this->actingAs($user);
        foreach (['words.index', 'words.create', 'fields.index', 'study.index'] as $page) {
            // study page includes the common logout form.
            $this->assertEveryPostFormHasToken($this->get(route($page))->assertOk()->getContent());
        }
        $this->assertEveryPostFormHasToken($this->get(route('words.show', $word))->assertOk()->getContent());
    }

    // 更新系ルートとCSRFミドルウェアの設定を確認する。
    public function test_all_mutating_named_routes_use_web_middleware_without_explicit_csrf_exception(): void
    {
        $routes = [
            'login.attempt', 'register.store', 'logout', 'words.store', 'words.update',
            'words.mastery', 'words.destroy', 'fields.store', 'fields.update',
            'fields.destroy', 'units.store', 'units.update', 'units.destroy',
        ];
        // A newly added mutating route must be added to the CSRF inventory.
        $actual = [];
        foreach (Route::getRoutes() as $route) {
            if (in_array('GET', $route->methods(), true)) continue;
            if (in_array('HEAD', $route->methods(), true)) continue;
            if (in_array('OPTIONS', $route->methods(), true)) continue;
            if ($route->getName() === null) continue;
            $actual[] = $route->getName();
        }
        sort($routes);
        sort($actual);
        $this->assertSame($routes, $actual, 'The mutating route inventory changed; review CSRF coverage.');
        foreach ($routes as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, $name);
            $this->assertContains('web', $route->gatherMiddleware(), $name . ' must use web middleware');
            $this->assertNotContains('withoutMiddleware', $route->gatherMiddleware());
        }
        $bootstrap = (string) file_get_contents(dirname(__DIR__, 3) . '/bootstrap/app.php');
        $this->assertStringNotContainsString('preventRequestForgery(', $bootstrap, 'Custom CSRF exceptions must be reviewed.');
    }
}
