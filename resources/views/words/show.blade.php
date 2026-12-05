@extends('layouts.app')
{{-- タイトルの単語名はBladeのエスケープ出力を使い、HTMLとして解釈させない。 --}}
@section('title'){{ $word->term }}@endsection
@section('breadcrumb','単語の詳細')
@section('content')
<div class="page-heading">
    <div>
        <a href="{{ route('words.index') }}" class="backlink">← ライブラリに戻る</a>
        <div class="eyebrow">WORD DETAIL / {{ str_pad((string)$word->id,4,'0',STR_PAD_LEFT) }}</div>
        <h1 class="word-display-title">{{ $word->term }}<span class="headline-period">.</span></h1>
        <div class="detail-metadata">
            <span class="level-badge level-{{ $word->mastery }}">{{ [1=>'まだ知らない',2=>'学習中',3=>'理解できた'][$word->mastery] }}</span>
            @if($word->field)
            <span class="field-tag shade-{{ $word->field->color }}">{{ $word->field->name }}</span>
            @endif
            @if($word->unit)
            <span>{{ $word->unit->name }}</span>
            @endif
            <span>登録日 {{ $word->created_at->format('Y.m.d') }}</span>
        </div>
    </div>
</div>
{{-- 本人の単語の編集フォームと削除フォームを表示する。 --}}
<div class="editor-layout">
    <section class="editor-card">
        <div class="editor-card-top"><span class="editor-step">EDIT YOUR KNOWLEDGE</span><span class="subtle-marker">✎</span></div>
        {{-- 編集した単語を更新ルートへ送る。 --}}
        <form method="POST" action="{{ route('words.update',$word) }}">
            {{-- CSRFトークンを送信し、Laravelへ本来のHTTPメソッドを通知する。 --}}
            @csrf
            @method('PUT')
            @include('components.word-form')
            <div class="editor-actions"><a href="{{ route('words.index') }}" class="btn btn-ghost">一覧へ戻る</a><button class="btn btn-primary" type="submit">変更を保存する →</button></div>
        </form>
    </section>
    <aside class="editor-aside">
        <div class="helper-note">
            <span class="helper-icon">✳</span>
            <h3>{{ $word->has_meaning ? '知識を育てよう。' : '意味は、まだ空欄。' }}</h3>
            <p>{{ $word->has_meaning ? '理解が深まったら、定義やメモを更新していきましょう。' : 'この言葉が分かったときに、意味を書き足せます。' }}</p>
            <div class="helper-divider"></div>
            <div class="helper-mini"><span>✦</span> 習熟度はいつでも変更可能</div>
            <div class="helper-mini"><span>✎</span> 例文やメモを自由に追記</div>
        </div>
        <div class="danger-card">
            <h4>この単語を削除</h4>
            <p>削除すると元に戻せません。</p>
            <form method="POST" action="{{ route('words.destroy',$word) }}" onsubmit="return confirm('この単語を削除しますか？')">
                {{-- CSRFトークンを送信し、Laravelへ本来のHTTPメソッドを通知する。 --}}
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">単語を削除する</button>
            </form>
        </div>
    </aside>
</div>
@endsection
