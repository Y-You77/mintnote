<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** IDOR: ownership scope on all object identifiers, including indirect references. */
// 【セキュリティ】他人の単語・分野・単元を読み書きできないことを確認。
class IdorTest extends TestCase
{
    use RefreshDatabase;

    // 別ユーザーの単語への閲覧・更新・習熟度変更・削除を拒否する。
    public function test_other_users_word_cannot_be_read_changed_mastered_or_deleted(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();
        $word = $owner->words()->create(['term' => 'SECRET-WORD', 'meaning' => 'PRIVATE-MEANING', 'mastery' => 1]);
        $this->actingAs($attacker);
        $this->get(route('words.show', $word))->assertNotFound();
        $this->put(route('words.update', $word), ['term' => 'HACKED'])->assertNotFound();
        $this->patch(route('words.mastery', $word), ['mastery' => 3])->assertNotFound();
        $this->delete(route('words.destroy', $word))->assertNotFound();
        $this->get(route('words.index'))->assertDontSee('SECRET-WORD')->assertDontSee('PRIVATE-MEANING');
        // 検索語そのものは検索フォームに表示されるため、検索結果に他人の単語が含まれないことを検証する。
        $this->get(route('words.index', ['q' => 'SECRET-WORD']))
            ->assertOk()
            ->assertViewHas('words', fn ($words) => $words->total() === 0);
        $this->get(route('study.index'))->assertDontSee('SECRET-WORD');
        $this->assertDatabaseHas('words', ['id' => $word->id, 'term' => 'SECRET-WORD', 'mastery' => 1]);
    }

    // 他人の分野・単元の閲覧・更新・削除を拒否する。
    public function test_other_users_field_and_units_cannot_be_listed_updated_or_deleted(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();
        $field = $owner->fields()->create(['name' => 'PRIVATE-FIELD', 'color' => 'sky']);
        $unit = $owner->units()->create(['name' => 'PRIVATE-UNIT', 'field_id' => $field->id]);
        $this->actingAs($attacker)->get(route('fields.index'))->assertDontSee('PRIVATE-FIELD')->assertDontSee('PRIVATE-UNIT');
        $this->put(route('fields.update', $field), ['name' => 'HACKED', 'color' => 'sky'])->assertNotFound();
        $this->delete(route('fields.destroy', $field))->assertNotFound();
        $this->put(route('units.update', $unit), ['name' => 'HACKED'])->assertNotFound();
        $this->delete(route('units.destroy', $unit))->assertNotFound();
        $this->assertDatabaseHas('fields', ['id' => $field->id, 'name' => 'PRIVATE-FIELD']);
        $this->assertDatabaseHas('units', ['id' => $unit->id, 'name' => 'PRIVATE-UNIT']);
    }

    // 別ユーザーの分類IDを自分の単語に指定できないことを確認する。
    public function test_other_users_field_and_unit_ids_cannot_be_attached_to_new_or_existing_words(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();
        $field = $owner->fields()->create(['name' => 'SECRET-FIELD', 'color' => 'mint']);
        $unit = $owner->units()->create(['name' => 'SECRET-UNIT', 'field_id' => $field->id]);
        $ownWord = $attacker->words()->create(['term' => 'OWN', 'mastery' => 1]);
        $this->actingAs($attacker);
        $this->post(route('words.store'), ['term' => 'ATTACH', 'field_id' => $field->id, 'unit_id' => $unit->id])
            ->assertSessionHasErrors(['field_id', 'unit_id']);
        $this->put(route('words.update', $ownWord), ['term' => 'OWN', 'field_id' => $field->id])
            ->assertSessionHasErrors('field_id');
        $this->post(route('units.store'), ['name' => 'ATTACH', 'field_id' => $field->id])
            ->assertSessionHasErrors('field_id');
        $this->assertDatabaseMissing('words', ['term' => 'ATTACH']);
        $this->assertDatabaseHas('words', ['id' => $ownWord->id, 'field_id' => null]);
        $this->assertDatabaseMissing('units', ['name' => 'ATTACH']);
    }

    // 自分の単元でも、所属しない分野への付け替えを拒否する。
    public function test_unit_cannot_be_assigned_to_a_different_field_even_of_same_user(): void
    {
        $user = User::factory()->create();
        $a = $user->fields()->create(['name' => 'A', 'color' => 'mint']);
        $b = $user->fields()->create(['name' => 'B', 'color' => 'sky']);
        $unit = $user->units()->create(['name' => 'U', 'field_id' => $a->id]);
        $this->actingAs($user)->post(route('words.store'), ['term' => 'UNSAFE', 'field_id' => $b->id, 'unit_id' => $unit->id])
            ->assertSessionHasErrors('unit_id');
        $this->assertDatabaseMissing('words', ['term' => 'UNSAFE']);
    }
}
