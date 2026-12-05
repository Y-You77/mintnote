@extends('layouts.guest')
@section('title','ログイン')
@section('content')
<div class="guest-heading">
    <div class="mini-label">WELCOME BACK ✳</div>
    <h2>おかえりなさい。</h2>
    <p>あなたのことばのノートを開きましょう。</p>
</div>
{{-- 認証エラーがある場合のみメッセージを表示する。 --}}
@if($errors->any())
<div class="notice error">{{ $errors->first() }}</div>
@endif
{{-- ログイン情報を認証ルートへ送る。 --}}
<form method="POST" action="{{ route('login.attempt') }}" class="guest-form">
    @csrf
    <label class="field-label" for="email">メールアドレス</label>
    <input required autofocus class="input" type="email" id="email" name="email" autocomplete="email" value="{{ old('email') }}" placeholder="hello@example.com">
    <label class="field-label" for="password">パスワード</label>
    <input required class="input" type="password" id="password" name="password" autocomplete="current-password" placeholder="8文字以上">
    <button type="submit" class="btn btn-primary btn-block">ログインする <span>→</span></button>
</form>
<p class="guest-switch">はじめて利用する方は <a href="{{ route('register') }}">新規登録</a></p>
@endsection
