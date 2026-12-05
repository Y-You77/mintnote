@extends('layouts.app')
@section('title','単語ライブラリ')
@section('breadcrumb','単語ライブラリ')
@section('content')
{{-- 単語一覧のヘッダーと新規登録へのリンク。 --}}
<div class="page-hero">
    <div>
        <div class="eyebrow"><span class="little-sun">✺</span> YOUR KNOWLEDGE LIBRARY</div>
        <h1>ことばを集めよう<span class="headline-period">.</span></h1>
        <p>わからないままでも、まずはメモ。<br class="only-mobile">少しずつ「知っている」を増やしていこう。</p>
    </div>
    <a href="{{ route('words.create') }}" class="btn btn-primary hero-action">＋ 単語を追加</a>
    <div class="hero-decoration" aria-hidden="true"><span class="decor-circle">✳</span><span class="decor-small">✦</span></div>
</div>
{{-- ログイン中のユーザーの単語数を集計別に表示する。 --}}
<div class="stats-grid">
    <a href="{{ route('words.index') }}" class="stat-card stat-total">
        <div class="stat-upper"><span>すべての単語</span><span class="stat-icon">▦</span></div>
        <div class="stat-number">{{ $stats['all'] }}<small>語</small></div>
        <div class="stat-desc">あなたの知識のストック</div>
    </a>
    <a href="{{ route('words.index',['missing'=>1]) }}" class="stat-card stat-missing">
        <div class="stat-upper"><span>意味を待っている</span><span class="stat-icon">✎</span></div>
        <div class="stat-number">{{ $stats['undefined'] }}<small>語</small></div>
        <div class="stat-desc">あとから書き足せばOK</div>
    </a>
    <a href="{{ route('words.index',['mastery'=>3]) }}" class="stat-card stat-mastered">
        <div class="stat-upper"><span>理解できた</span><span class="stat-icon">✦</span></div>
        <div class="stat-number">{{ $stats['mastered'] }}<small>語</small></div>
        <div class="stat-desc">積み重ねた学びの成果</div>
    </a>
</div>
{{-- 現在の検索結果件数と分類管理へのリンク。 --}}
<div class="section-toolbar">
    <div>
        <div class="eyebrow tiny-eyebrow">WORD COLLECTION</div>
        <h2>単語ライブラリ <span class="count-chip">{{ $words->total() }}</span></h2>
    </div>
    <a class="text-link" href="{{ route('fields.index') }}">分野・単元を管理 →</a>
</div>
{{-- 検索フォーム、単語一覧、クイック登録を配置する。 --}}
<div class="content-layout">
    <div class="content-primary">
        {{-- 検索語と絞り込み条件を一覧のURLへ送る。 --}}
        <form action="{{ route('words.index') }}" method="GET" class="filter-panel">
            <div class="search-row">
                <div class="search-input"><span class="search-symbol">⌕</span><input name="q" value="{{ request('q') }}" placeholder="単語・意味・メモを検索" aria-label="単語を検索"></div>
                <button class="btn btn-dark" type="submit">検索する →</button>
            </div>
            <div class="filter-row">
                <select name="field" class="filter-select" aria-label="分野" data-filter-field>
                    <option value="">すべての分野</option>
                    @foreach($fields as $field)
                    <option value="{{ $field->id }}" @selected((string)request('field')===(string)$field->id)>{{ $field->name }}</option>
                    @endforeach
                </select>
                <select name="unit" class="filter-select" aria-label="単元" data-filter-unit>
                    <option value="">すべての単元</option>
                    @foreach($fields as $field)
            @foreach($field->units as $unit)
                    <option data-field="{{ $field->id }}" value="{{ $unit->id }}" @selected((string)request('unit')===(string)$unit->id)>{{ $unit->name }}</option>
                    @endforeach
            @endforeach
                </select>
                <select name="mastery" class="filter-select" aria-label="習熟度">
                    <option value="">すべての習熟度</option>
                    <option value="1" @selected(request('mastery')==='1')>まだ知らない</option>
                    <option value="2" @selected(request('mastery')==='2')>学習中</option>
                    <option value="3" @selected(request('mastery')==='3')>理解できた</option>
                </select>
                <select name="sort" class="filter-select" aria-label="並べ替え">
                    <option value="newest" @selected(request('sort','newest')==='newest')>新しい順</option>
                    <option value="oldest" @selected(request('sort')==='oldest')>古い順</option>
                    <option value="az" @selected(request('sort')==='az')>名前順</option>
                    <option value="mastery" @selected(request('sort')==='mastery')>習熟度が低い順</option>
                </select>
                <label class="check-filter"><input type="checkbox" name="missing" value="1" @checked(request('missing')==='1')> 意味が未入力</label>
                <a class="filter-reset" href="{{ route('words.index') }}">クリア</a>
            </div>
        </form>
        @if($words->isEmpty())
        <div class="empty-state">
            <div class="empty-art">✳</div>
            <h3>まだ、ここには言葉がありません。</h3>
            <p>思いついた言葉をひとつ登録して、<br>あなただけの知識の庭を育てましょう。</p>
            <a class="btn btn-primary" href="{{ route('words.create') }}">＋ 最初の単語を登録する</a>
        </div>
        @else
        <div class="word-list">
            {{-- 取得した1ページ分の単語を順番に表示する。 --}}
            @foreach($words as $word)
            <a class="word-item" href="{{ route('words.show',$word) }}">
                <span class="word-initial shade-{{ $word->field->color??'mint' }}">{{ mb_strtoupper(mb_substr($word->term,0,1)) }}</span>
                <span class="word-main"><span class="word-title">{{ $word->term }}</span><span class="word-preview">{{ $word->has_meaning ? \Illuminate\Support\Str::limit($word->meaning,72) : '意味はまだ未入力。あとから追加できます。' }}</span><span class="word-meta">@if($word->field)<span class="field-tag shade-{{ $word->field->color }}">{{ $word->field->name }}</span>@endif @if($word->unit)<span class="meta-separator">/</span>{{ $word->unit->name }}@endif<span class="word-date">{{ $word->created_at->format('Y.m.d') }}</span></span></span>
                <span class="level-badge level-{{ $word->mastery }}">{{ [1=>'まだ知らない',2=>'学習中',3=>'理解できた'][$word->mastery] }}</span><span class="word-chevron">›</span>
            </a>
            @endforeach
        </div>
        <div class="pagination-wrap">
            <nav class="simple-pages" aria-label="ページ切り替え">
                <span>{{ $words->currentPage() }} / {{ $words->lastPage() }} ページ</span>
                <div style="display:flex;gap:8px">
                    @if($words->onFirstPage())
                    <span>← 前へ</span>
                    @else
                    <a href="{{ $words->previousPageUrl() }}">← 前へ</a>
                    @endif
                    @if($words->hasMorePages())
                    <a href="{{ $words->nextPageUrl() }}">次へ →</a>
                    @else
                    <span>次へ →</span>
                    @endif
                </div>
            </nav>
        </div>
        @endif
    </div>
    {{-- 右側の単語クイック登録と復習への案内。 --}}
    <aside class="content-aside">
        <div class="quick-card">
            <div class="quick-card-header"><span class="quick-icon">✳</span><strong>クイック登録</strong></div>
            <p>単語だけでも登録できます。意味は理解できたときに。</p>
            <form method="POST" action="{{ route('words.store') }}">
                @csrf
                <input type="text" name="term" required maxlength="200" aria-label="登録する単語" placeholder="新しい単語を入力…" class="input">
                <button class="btn btn-primary btn-block" type="submit">＋ ノートに追加</button>
            </form>
        </div>
        <div class="study-card">
            <span class="study-decor">✦</span>
            <div class="mini-label">LEARN & REMEMBER</div>
            <h3>覚えたかどうか、<br>確かめてみよう。</h3>
            <p>意味を登録した単語をカード形式で復習できます。</p>
            <a href="{{ route('study.index') }}" class="btn btn-outline">復習をはじめる →</a>
        </div>
    </aside>
</div>
@endsection
