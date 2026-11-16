<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
class AuthController extends Controller {
 public function loginForm():View{return view('auth.login');}
 public function registerForm():View{return view('auth.register');}
 public function login(Request $request):RedirectResponse {
  $credentials=$request->validate(['email'=>['required','email'],'password'=>['required','string']]);
  if (!Auth::attempt($credentials)) return back()->withErrors(['email'=>'メールアドレスかパスワードが正しくありません。'])->onlyInput('email');
  $request->session()->regenerate();
  return redirect()->intended(route('words.index'));
 }
 public function register(Request $request):RedirectResponse {
  $data=$request->validate([
   'name'=>['required','string','max:100'],
   'email'=>['required','email','max:255','unique:users,email'],
   'password'=>['required','confirmed',Password::min(8)],
  ]);
  $user=User::create($data);
  Auth::login($user);
  $request->session()->regenerate();
  return redirect()->route('words.index')->with('success','Mintnoteへようこそ！まずは単語を1つ登録してみましょう。');
 }
 public function logout(Request $request):RedirectResponse {
  Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
  return redirect()->route('login');
 }
}
