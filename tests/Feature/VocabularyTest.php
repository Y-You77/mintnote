<?php
namespace Tests\Feature;
use App\Models\Field;
use App\Models\Unit;
use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class VocabularyTest extends TestCase {
 use RefreshDatabase;
 public function test_guest_cannot_access_words():void {
  $this->get('/words')->assertRedirect('/login');
 }
 public function test_a_word_can_be_added_without_a_meaning_and_completed_later():void {
  $user=User::factory()->create();
  $this->actingAs($user)->post(route('words.store'),['term'=>'OSPF'])->assertRedirect();
  $word=$user->words()->firstOrFail();
  $this->assertSame('OSPF',$word->term);
  $this->assertNull($word->meaning);
  $this->assertSame(1,$word->mastery);
  $this->actingAs($user)->put(route('words.update',$word),['term'=>'OSPF','meaning'=>'リンクステート型のルーティングプロトコル','mastery'=>2])->assertRedirect(route('words.show',$word));
  $this->assertDatabaseHas('words',['id'=>$word->id,'mastery'=>2,'meaning'=>'リンクステート型のルーティングプロトコル']);
 }
 public function test_users_cannot_read_update_or_delete_other_users_words():void {
  $alice=User::factory()->create(); $bob=User::factory()->create();
  $word=$alice->words()->create(['term'=>'ACL','mastery'=>1]);
  $this->actingAs($bob)->get(route('words.show',$word))->assertNotFound();
  $this->actingAs($bob)->put(route('words.update',$word),['term'=>'changed'])->assertNotFound();
  $this->actingAs($bob)->delete(route('words.destroy',$word))->assertNotFound();
  $this->assertDatabaseHas('words',['id'=>$word->id,'term'=>'ACL']);
 }
 public function test_word_unit_must_belong_to_selected_field_and_user():void {
  $alice=User::factory()->create(); $bob=User::factory()->create();
  $a=$alice->fields()->create(['name'=>'ネットワーク','color'=>'mint']);
  $b=$alice->fields()->create(['name'=>'セキュリティ','color'=>'sky']);
  $unit=$alice->units()->create(['name'=>'OSPF','field_id'=>$a->id]);
  $this->actingAs($alice)->post(route('words.store'),['term'=>'LSA','field_id'=>$b->id,'unit_id'=>$unit->id])->assertSessionHasErrors('unit_id');
  $this->assertDatabaseMissing('words',['term'=>'LSA']);
  $this->actingAs($bob)->post(route('words.store'),['term'=>'LSA','field_id'=>$a->id])->assertSessionHasErrors('field_id');
 }
 public function test_words_are_separated_by_user_and_filterable():void {
  $alice=User::factory()->create(); $bob=User::factory()->create();
  $alice->words()->create(['term'=>'ルーティング','mastery'=>1]);
  $alice->words()->create(['term'=>'OSI','meaning'=>'7階層モデル','mastery'=>3]);
  $bob->words()->create(['term'=>'HIDDEN WORD','mastery'=>1]);
  $this->actingAs($alice)->get(route('words.index'))->assertSee('ルーティング')->assertDontSee('HIDDEN WORD');
  $this->actingAs($alice)->get(route('words.index',['missing'=>1]))->assertSee('ルーティング')->assertDontSee('7階層モデル');
  $this->actingAs($alice)->get(route('words.index',['mastery'=>3]))->assertSee('OSI')->assertDontSee('ルーティング');
 }
 public function test_study_cards_show_only_defined_words():void {
  $user=User::factory()->create();
  $user->words()->create(['term'=>'DNS','meaning'=>'ドメイン名を解決する仕組み','mastery'=>1]);
  $user->words()->create(['term'=>'TBD-NOT-YET','mastery'=>1]);
  $this->actingAs($user)->get(route('study.index'))->assertOk()->assertSee('DNS')->assertDontSee('TBD-NOT-YET');
 }
 public function test_field_deletion_keeps_words():void {
  $user=User::factory()->create();
  $field=$user->fields()->create(['name'=>'Linux','color'=>'mint']);
  $word=$user->words()->create(['term'=>'systemctl','field_id'=>$field->id,'mastery'=>1]);
  $this->actingAs($user)->delete(route('fields.destroy',$field))->assertRedirect();
  $this->assertDatabaseHas('words',['id'=>$word->id,'field_id'=>null]);
 }
}
