<?php

namespace Tests\Feature\Functional;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// 【機能】単語の登録・編集・習熟度・削除・簡易登録。
class WordManagementTest extends TestCase
{
    use RefreshDatabase;

    // 単語のCRUDと習熟度変更の正常系を確認する。
    public function test_create_edit_mastery_and_delete_word(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('words.create'))->assertOk();
        $this->actingAs($user)->post(route('words.store'), ['term' => 'OSPF'])
            ->assertRedirect();
        $word = $user->words()->firstOrFail();
        $this->assertSame('OSPF', $word->term);
        $this->assertNull($word->meaning);
        $this->assertSame(1, $word->mastery);

        $this->put(route('words.update', $word), [
            'term' => 'OSPF', 'meaning' => 'ルーティングプロトコル',
            'example' => '経路を計算する', 'memo' => '復習する', 'mastery' => 2,
        ])->assertRedirect(route('words.show', $word));
        $this->assertDatabaseHas('words', ['id' => $word->id, 'meaning' => 'ルーティングプロトコル', 'mastery' => 2]);
        $this->patch(route('words.mastery', $word), ['mastery' => 3])->assertRedirect();
        $this->assertDatabaseHas('words', ['id' => $word->id, 'mastery' => 3]);
        $this->get(route('words.show', $word))->assertOk()->assertSee('OSPF');
        $this->delete(route('words.destroy', $word))->assertRedirect(route('words.index'));
        $this->assertDatabaseMissing('words', ['id' => $word->id]);
    }

    // 簡易登録で意味や習熟度の既定値が使われるか確認する。
    public function test_quick_registration_uses_default_values(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('words.store'), ['term' => 'DNS'])->assertRedirect();
        $this->assertDatabaseHas('words', ['user_id' => $user->id, 'term' => 'DNS', 'mastery' => 1]);
    }
}
