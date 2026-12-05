@extends('layouts.app')
@section('title','分野・単元の管理')
@section('breadcrumb','分野・単元')
{{-- 分野と単元の登録・編集フォームを表示する。 --}}
@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">ORGANIZE YOUR KNOWLEDGE</div>
        <h1>分野と単元を整理しよう<span class="headline-period">.</span></h1>
        <p>「ネットワーク → ルーティング」のように整理すると、復習したい単語が見つかりやすくなります。</p>
    </div>
</div>
{{-- 左側に登録済み分野・単元、右側に新規分野フォームを表示する。 --}}
<div class="taxonomy-layout">
    <section class="taxonomy-left">
        <div class="section-toolbar compact">
            <div>
                <div class="eyebrow tiny-eyebrow">YOUR CATEGORIES</div>
                <h2>登録した分野 <span class="count-chip">{{ $fields->count() }}</span></h2>
            </div>
        </div>
        @forelse($fields as $field)
        {{-- 分野ごとに「分野編集 → 単元編集・削除・追加 → 分野削除」をまとめる。 --}}
        <article class="field-panel">
            <div class="field-panel-header">
                <span class="field-marker shade-{{ $field->color }}">✳</span>
                <div><strong>{{ $field->name }}</strong><small>{{ $field->words_count }}語 / {{ $field->units->count() }}単元</small></div>
            </div>
            <form method="POST" action="{{ route('fields.update',$field) }}" class="field-edit-row">
                {{-- CSRFトークンを送信し、Laravelへ本来のHTTPメソッドを通知する。 --}}
                @csrf
                @method('PUT')
                <input class="input" name="name" aria-label="分野名" value="{{ $field->name }}" maxlength="80" required>
                <select class="input select color-select" name="color" aria-label="カラー">
                    <option value="mint" @selected($field->color==='mint')>ミント</option>
                    <option value="sky" @selected($field->color==='sky')>スカイ</option>
                    <option value="peach" @selected($field->color==='peach')>ピーチ</option>
                    <option value="lilac" @selected($field->color==='lilac')>ライラック</option>
                    <option value="lemon" @selected($field->color==='lemon')>レモン</option>
                </select>
                <button class="btn btn-small btn-outline" type="submit">保存</button>
            </form>
            <div class="unit-section">
                <div class="unit-heading">単元 <span>{{ $field->units->count() }}</span></div>
                @forelse($field->units as $unit)
                <div class="unit-row">
                    <form action="{{ route('units.update',$unit) }}" method="POST" class="unit-update">
                        {{-- CSRFトークンを送信し、Laravelへ本来のHTTPメソッドを通知する。 --}}
                        @csrf
                        @method('PUT')
                        <span class="unit-bullet">·</span>
                        <input class="unit-input" name="name" value="{{ $unit->name }}" maxlength="100" required aria-label="単元名">
                        <button class="tiny-button" type="submit">更新</button>
                    </form>
                    <form method="POST" action="{{ route('units.destroy',$unit) }}" onsubmit="return confirm('この単元を削除しますか？')">
                        {{-- CSRFトークンを送信し、Laravelへ本来のHTTPメソッドを通知する。 --}}
                        @csrf
                        @method('DELETE')
                        <button class="tiny-button danger-text" type="submit">削除</button>
                    </form>
                </div>
                @empty
                <p class="unit-empty">単元はまだありません。</p>
                @endforelse
                <form method="POST" action="{{ route('units.store') }}" class="add-unit-row">
                    @csrf
                    <input type="hidden" name="field_id" value="{{ $field->id }}">
                    <input class="input" name="name" maxlength="100" required placeholder="例：ルーティング">
                    <button class="btn btn-small btn-primary" type="submit">＋ 単元</button>
                </form>
            </div>
            <form method="POST" action="{{ route('fields.destroy',$field) }}" onsubmit="return confirm('この分野とその単元を削除しますか？単語自体は残ります。')" class="field-delete">
                {{-- CSRFトークンを送信し、Laravelへ本来のHTTPメソッドを通知する。 --}}
                @csrf
                @method('DELETE')
                <button type="submit" class="text-danger">この分野を削除</button>
            </form>
        </article>
        @empty
        <div class="empty-state">
            <div class="empty-art">◈</div>
            <h3>まだ分野がありません。</h3>
            <p>右側から最初の分野を作りましょう。</p>
        </div>
        @endforelse
    </section>
    <aside class="taxonomy-right">
        <div class="quick-card category-creator">
            <div class="quick-card-header"><span class="quick-icon">＋</span><strong>新しい分野</strong></div>
            <p>まず分野を作り、その下に単元を追加します。</p>
            <form method="POST" action="{{ route('fields.store') }}">
                @csrf
                <label class="field-label" for="new-field-name">分野名</label>
                <input id="new-field-name" name="name" class="input" placeholder="例：セキュリティ" maxlength="80" required>
                <label class="field-label" for="new-field-color">テーマカラー</label>
                <select name="color" id="new-field-color" class="input select">
                    <option value="mint">ミント</option>
                    <option value="sky">スカイ</option>
                    <option value="peach">ピーチ</option>
                    <option value="lilac">ライラック</option>
                    <option value="lemon">レモン</option>
                </select>
                <button class="btn btn-primary btn-block" type="submit">＋ 分野を作成</button>
            </form>
        </div>
        <div class="taxonomy-hint">
            <span>✳</span>
            <p>分野や単元を削除しても単語は消えず、分類なしの状態になります。</p>
        </div>
    </aside>
</div>
@endsection
