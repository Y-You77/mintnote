@extends('layouts.guest')
@section('title','新規登録')
@section('content')
<div class="guest-heading">
    <div class="mini-label">START YOUR NOTEBOOK ✳</div>
    <h2>学びを、ここから。</h2>
    <p>無料であなた専用の単語ノートを作成できます。</p>
</div>
{{-- 入力値検証に失敗した場合はエラーを一覧表示する。 --}}
@if($errors->any())
<div class="notice error">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
{{-- 新しいユーザーの登録情報を送る。 --}}
<form method="POST" action="{{ route('register.store') }}" class="guest-form">
    @csrf
    <label class="field-label" for="name">お名前</label>
    <input required autofocus class="input" type="text" id="name" name="name" maxlength="100" autocomplete="name" value="{{ old('name') }}" placeholder="例：山田 太郎">
    <label class="field-label" for="email">メールアドレス</label>
    <input required class="input" type="email" id="email" name="email" autocomplete="email" value="{{ old('email') }}" placeholder="hello@example.com">
    <label class="field-label" for="password">パスワード（8文字以上）</label>
    <input required class="input" type="password" id="password" minlength="8" name="password" autocomplete="new-password">
    <label class="field-label" for="password_confirmation">パスワード（確認）</label>
    <input required class="input" type="password" id="password_confirmation" minlength="8" name="password_confirmation" autocomplete="new-password">
    <button type="submit" class="btn btn-primary btn-block">ノートをはじめる <span>→</span></button>
</form>
<p class="guest-switch">すでにアカウントをお持ちですか？ <a href="{{ route('login') }}">ログイン</a></p>
@endsection
