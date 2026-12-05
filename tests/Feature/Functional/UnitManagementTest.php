<?php

namespace Tests\Feature\Functional;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// 【機能】単元の作成・編集・削除と単語データへの影響。
class UnitManagementTest extends TestCase
{
    use RefreshDatabase;

    // 単元を削除しても登録済み単語が消えないことを確認する。
    public function test_units_can_be_created_updated_and_deleted_without_deleting_words(): void
    {
        $user = User::factory()->create();
        $field = $user->fields()->create(['name' => 'ネットワーク', 'color' => 'mint']);
        $this->actingAs($user)->post(route('units.store'), ['field_id' => $field->id, 'name' => '基礎'])->assertRedirect();
        $unit = $user->units()->firstOrFail();
        $word = $user->words()->create(['term' => 'DNS', 'field_id' => $field->id, 'unit_id' => $unit->id, 'mastery' => 1]);
        $this->put(route('units.update', $unit), ['name' => '応用'])->assertRedirect();
        $this->assertDatabaseHas('units', ['id' => $unit->id, 'name' => '応用']);
        $this->delete(route('units.destroy', $unit))->assertRedirect();
        $this->assertDatabaseMissing('units', ['id' => $unit->id]);
        $this->assertDatabaseHas('words', ['id' => $word->id, 'unit_id' => null]);
    }
}
