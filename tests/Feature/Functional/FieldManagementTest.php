<?php

namespace Tests\Feature\Functional;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FieldManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_fields_can_be_created_updated_and_deleted_without_deleting_words(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('fields.index'))->assertOk();
        $this->post(route('fields.store'), ['name' => 'Linux', 'color' => 'mint'])->assertRedirect();
        $field = $user->fields()->firstOrFail();
        $this->put(route('fields.update', $field), ['name' => 'Linux基礎', 'color' => 'sky'])->assertRedirect();
        $this->assertDatabaseHas('fields', ['id' => $field->id, 'name' => 'Linux基礎', 'color' => 'sky']);
        $word = $user->words()->create(['term' => 'systemctl', 'field_id' => $field->id, 'mastery' => 1]);
        $this->delete(route('fields.destroy', $field))->assertRedirect();
        $this->assertDatabaseMissing('fields', ['id' => $field->id]);
        $this->assertDatabaseHas('words', ['id' => $word->id, 'field_id' => null]);
    }
}
