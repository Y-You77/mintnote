<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AuthenticationTest extends TestCase {
 use RefreshDatabase;
 public function test_user_can_register_and_login():void {
  $this->post(route('register.store'),[
   'name'=>'学習者','email'=>'learner@example.test','password'=>'strong-password123','password_confirmation'=>'strong-password123',
  ])->assertRedirect(route('words.index'));
  $this->assertAuthenticated();
  $this->post(route('logout'))->assertRedirect(route('login'));
  $this->assertGuest();
  $this->post(route('login.attempt'),['email'=>'learner@example.test','password'=>'strong-password123'])->assertRedirect(route('words.index'));
  $this->assertAuthenticated();
 }
}
