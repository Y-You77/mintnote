<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Unexpected user_id/id/role attributes must not change ownership or privileged fields. */
// 【セキュリティ】user_idなど許可していない列の書き換えを防ぐ。
class MassAssignmentTest extends TestCase
{
    use RefreshDatabase;

    // 登録で意図しない管理属性を上書きさせない。
    public function test_extra_attributes_cannot_change_new_registration_identity_fields(): void
    {
        $this->post(route('register.store'), [
            'name' => 'User', 'email' => 'new@example.test',
            'password' => 'strong-password-123', 'password_confirmation' => 'strong-password-123',
            'id' => 987654, 'is_admin' => true, 'remember_token' => 'fake-token',
        ])->assertRedirect(route('words.index'));
        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertNotSame(987654, $user->id);
        $this->assertNull($user->remember_token);
    }

    // 単語登録・更新・習熟度変更で所有者IDを変えさせない。
    public function test_word_create_update_and_mastery_ignore_privileged_fields(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $this->actingAs($bob)->post(route('words.store'), [
            'term' => 'SAFE', 'mastery' => 1, 'id' => 999999, 'user_id' => $alice->id,
            'created_at' => '2000-01-01 00:00:00',
        ])->assertRedirect();
        $word = $bob->words()->firstOrFail();
        $this->assertNotSame(999999, $word->id);
        $this->assertSame($bob->id, $word->user_id);
        $this->put(route('words.update', $word), [
            'term' => 'SAFE2', 'user_id' => $alice->id, 'id' => 999999,
        ])->assertRedirect();
        $this->patch(route('words.mastery', $word), ['mastery' => 2, 'user_id' => $alice->id])->assertRedirect();
        $this->assertDatabaseHas('words', ['id' => $word->id, 'user_id' => $bob->id, 'term' => 'SAFE2', 'mastery' => 2]);
    }

    // 分野・単元で所有者IDや親分野を不正変更させない。
    public function test_field_and_unit_create_update_ignore_user_id_and_field_reassignment(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $bobField = $bob->fields()->create(['name' => 'B', 'color' => 'mint']);
        $otherField = $bob->fields()->create(['name' => 'C', 'color' => 'sky']);
        $this->actingAs($bob)->post(route('fields.store'), [
            'name' => 'D', 'color' => 'mint', 'user_id' => $alice->id, 'id' => 999999,
        ])->assertRedirect();
        $field = $bob->fields()->where('name', 'D')->firstOrFail();
        $this->assertSame($bob->id, $field->user_id);
        $this->put(route('fields.update', $field), [
            'name' => 'E', 'color' => 'mint', 'user_id' => $alice->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('fields', ['id' => $field->id, 'user_id' => $bob->id]);

        $this->post(route('units.store'), [
            'name' => 'U', 'field_id' => $bobField->id, 'user_id' => $alice->id, 'id' => 999999,
        ])->assertRedirect();
        $unit = $bob->units()->where('name', 'U')->firstOrFail();
        $this->assertSame($bob->id, $unit->user_id);
        $this->put(route('units.update', $unit), [
            'name' => 'U2', 'field_id' => $otherField->id, 'user_id' => $alice->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('units', ['id' => $unit->id, 'user_id' => $bob->id, 'field_id' => $bobField->id]);
    }
}
