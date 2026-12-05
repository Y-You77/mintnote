@extends('layouts.app')
@section('title','復習カード')
@section('breadcrumb','復習カード')
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">FLIP & REMEMBER</div>
        <h1>知識を確かめよう<span class="headline-period">.</span></h1>
        <p>単語を見て意味を思い出し、カードをめくって答え合わせをしよう。</p>
    </div>
</div>
{{-- 学習できる単語が0件なら空状態を表示し、それ以外はカードを表示する。 --}}
@if($words->isEmpty())
<div class="empty-state empty-study">
    <div class="empty-art">✦</div>
    <h3>復習できる単語はまだありません。</h3>
    <p>単語に意味を追加すると、ここでカード形式の復習ができます。</p>
    <a class="btn btn-primary" href="{{ route('words.index') }}">単語ライブラリを見る →</a>
</div>
@else
<div class="study-workspace">
    <div class="study-info">
        <span class="study-label">STUDY SESSION</span>
        <span class="study-progress">カード <strong data-card-count>1 / {{ $words->count() }}</strong></span>
    </div>
    <div class="progress-track">
        <div class="progress-fill" data-progress style="width: {{ round(100 / $words->count(),2) }}%"></div>
    </div>
    {{-- JavaScriptが data-study-deck 以下のカードを1枚ずつ切り替える。 --}}
    <div data-study-deck>
        {{-- 単語ごとに、問題と最初は非表示の答えを用意する。 --}}
        @foreach($words as $index=>$word)
        <div class="study-slide" data-slide {{ $index>0 ? 'hidden' : '' }}>
            <div class="flashcard">
                <div class="flashcard-header">
                    <span class="card-left-meta">{{ $word->field->name ?? '分類なし' }} @if($word->unit) / {{ $word->unit->name }} @endif</span>
                    <span class="level-badge level-{{ $word->mastery }}">{{ [1=>'まだ知らない',2=>'学習中',3=>'理解できた'][$word->mastery] }}</span>
                </div>
                <div class="flashcard-content">
                    <div class="card-eyebrow">WHAT DOES THIS MEAN?</div>
                    <h2>{{ $word->term }}</h2>
                    <p class="card-prompt">意味を思い出してみましょう。</p>
                </div>
                <div class="flashcard-answer" data-answer hidden>
                    <div class="answer-eyebrow">ANSWER / 意味・定義</div>
                    <div class="answer-text">{{ $word->meaning }}</div>
                    @if($word->example)
                    <div class="answer-example">例文・補足例：{{ $word->example }}</div>
                    @endif
                </div>
            </div>
            <div class="flashcard-controls">
                <button type="button" class="btn btn-dark reveal-button" data-reveal>意味を表示する ↓</button>
                <div class="study-actions" data-after-reveal hidden>
                    <div class="study-question">どのくらい理解できましたか？</div>
                    <div class="study-level-buttons">
                        @foreach([1=>'まだ知らない',2=>'学習中',3=>'理解できた'] as $value=>$label)
                        <form action="{{ route('words.mastery',$word) }}" method="POST">
                            {{-- CSRFトークンを送信し、Laravelへ本来のHTTPメソッドを通知する。 --}}
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="mastery" value="{{ $value }}">
                            <button type="submit" class="btn study-level level-border-{{ $value }}">{{ $label }}</button>
                        </form>
                        @endforeach
                    </div>
                    <p class="study-save-hint">習熟度を変更すると記録され、このページが再読み込みされます。</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="study-navigation">
        <button type="button" data-prev class="btn btn-outline" disabled>← 前へ</button>
        <button type="button" data-next class="btn btn-primary" {{ $words->count()===1 ? 'disabled' : '' }}>次のカード →</button>
    </div>
    <p class="study-bottom-note">※ 意味が入力された単語から最大40件を表示します。習熟度の低い順です。</p>
</div>
@endif
@endsection
