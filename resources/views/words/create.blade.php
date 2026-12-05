@extends('layouts.app')
@section('title','単語を追加')
@section('breadcrumb','新しい単語')
{{-- 単語登録画面の本文を組み立てる。 --}}
@section('content')
<div class="page-heading">
    <div>
        <a href="{{ route('words.index') }}" class="backlink">← ライブラリに戻る</a>
        <div class="eyebrow">ADD TO YOUR NOTEBOOK</div>
        <h1>新しい単語をメモする<span class="headline-period">.</span></h1>
        <p>意味が分からなくても、単語だけの登録で大丈夫。</p>
    </div>
</div>
{{-- 共通の単語フォームを新規登録用として使用する。 --}}
<div class="editor-layout">
    <section class="editor-card">
        <div class="editor-card-top"><span class="editor-step">01 / WRITE A WORD</span><span class="subtle-marker">✳</span></div>
        <form method="POST" action="{{ route('words.store') }}">
            @csrf
            @include('components.word-form')
            <div class="editor-actions"><a href="{{ route('words.index') }}" class="btn btn-ghost">キャンセル</a><button type="submit" class="btn btn-primary">ノートに保存する →</button></div>
        </form>
    </section>
    <aside class="editor-aside">
        <div class="helper-note">
            <span class="helper-icon">✦</span>
            <h3>学びは、少しずつでいい。</h3>
            <p>言葉だけを記録しておけば、あとで調べたときに意味を追加できます。習熟度もいつでも変更できます。</p>
            <div class="helper-divider"></div>
            <div class="helper-mini"><span>01</span> 単語を記録する</div>
            <div class="helper-mini"><span>02</span> 意味をあとから追加</div>
            <div class="helper-mini"><span>03</span> 復習して習熟度を更新</div>
        </div>
    </aside>
</div>
@endsection
