<?php

namespace Tests\Feature\Functional;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// 【機能】検索、絞り込み、復習カードの表示。
class SearchAndStudyTest extends TestCase
{
    use RefreshDatabase;

    // 検索・絞り込み・学習画面の表示結果を確認する。
    public function test_word_search_filters_and_study_cards(): void
    {
        $user = User::factory()->create();
        $field = $user->fields()->create(['name' => 'ネットワーク', 'color' => 'mint']);
        $unit = $user->units()->create(['name' => '基本', 'field_id' => $field->id]);
        $user->words()->create(['term' => 'DNS', 'meaning' => '名前解決', 'mastery' => 3, 'field_id' => $field->id, 'unit_id' => $unit->id]);
        $user->words()->create(['term' => 'OSPF', 'mastery' => 1]);
        $user->words()->create(['term' => '0day', 'mastery' => 2]);

        $this->actingAs($user)->get(route('words.index', ['q' => 'DNS']))->assertOk()->assertSee('DNS')->assertDontSee('OSPF');
        $this->get(route('words.index', ['q' => '0']))->assertOk()->assertSee('0day')->assertDontSee('OSPF');
        $this->get(route('words.index', ['field' => $field->id, 'unit' => $unit->id]))->assertOk()->assertSee('DNS')->assertDontSee('OSPF');
        $this->get(route('words.index', ['mastery' => 3]))->assertOk()->assertSee('DNS')->assertDontSee('OSPF');
        $this->get(route('words.index', ['missing' => 1]))->assertOk()->assertSee('OSPF')->assertDontSee('名前解決');
        foreach (['newest', 'oldest', 'az', 'mastery'] as $sort) {
            $this->get(route('words.index', ['sort' => $sort]))->assertOk();
        }
        $this->get(route('study.index'))->assertOk()->assertSee('DNS')->assertDontSee('OSPF')->assertDontSee('0day');
    }
}
