<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    // GET /login: ログインフォームを表示する。
    public function loginForm(): View
    {
        return view('auth.login');
    }

    // GET /register: 新規登録フォームを表示する。
    public function registerForm(): View
    {
        return view('auth.register');
    }

    // POST /login: 認証後にセッションを更新して移動する。
    public function login(Request $request): RedirectResponse
    {
        // メールアドレスとパスワードの入力形式を確認する。
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        // 認証に失敗したらメールアドレスだけをフォームに戻す。
        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'メールアドレスかパスワードが正しくありません。'])->onlyInput('email');
        }

        // 認証後に新しいセッションIDを発行する。
        $request->session()->regenerate();

        // ログイン前に開こうとしたページへ戻し、指定がなければ単語一覧へ進む。
        return redirect()->intended(route('words.index'));
    }

    // POST /register: 入力検証後にアカウントを作成してログインする。
    public function register(Request $request): RedirectResponse
    {
        // フォームから受け取った値を、以下のルールで検証する。
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // 検証済みの情報でユーザーを作成する。パスワードはUserモデルがハッシュ化する。
        $user = User::create($data);
        Auth::login($user);

        // 認証後に新しいセッションIDを発行する。
        $request->session()->regenerate();
        return redirect()->route('words.index')->with('success', 'Mintnoteへようこそ！まずは単語を1つ登録してみましょう。');
    }

    // POST /logout: ログイン状態と古いセッション情報を破棄する。
    public function logout(Request $request): RedirectResponse
    {
        // 現在のユーザーをログアウトさせる。
        Auth::logout();

        // ログイン中のセッションデータを破棄する。
        $request->session()->invalidate();

        // 次回の送信用にCSRFトークンを作り直す。
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
