<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#f6fbfa">
        <title>@yield('title', 'ことばのノート') · Mintnote</title>
        <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
        <script src="{{ asset('assets/app.js') }}" defer></script>
    </head>
    <body>
        {{-- ログイン後の共通画面。サイドバーと本文を組み合わせる。 --}}
        <div class="app-shell">
            <aside class="sidebar">
                <a href="{{ route('words.index') }}" class="brand" aria-label="Mintnote ホーム">
    <span class="brand-symbol"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M9 10.5c5.5-3.5 10-2.2 11 1.9 1-4.1 5.5-5.4 11-1.9v19c-5.5-2.9-10-1.5-11 1.2-1-2.7-5.5-4.1-11-1.2z" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linejoin="round"/><path d="M20 12.4v18.3" stroke="currentColor" stroke-width="2.5"/></svg></span>
    <span class="brand-name">mint<span>note</span><small>ことばの学習ノート</small></span>
   </a>
                <div class="side-caption">MY WORKSPACE</div>
                {{-- 各ページへのナビゲーション。現在のページだけactiveを付ける。 --}}
                <nav class="side-links" aria-label="メインメニュー">
                    <a class="nav-link {{ request()->routeIs('words.index') ? 'active' : '' }}" href="{{ route('words.index') }}"><span class="nav-icon">▦</span> 単語ライブラリ</a>
                    <a class="nav-link {{ request()->routeIs('words.create') ? 'active' : '' }}" href="{{ route('words.create') }}"><span class="nav-icon">＋</span> 新しい単語</a>
                    <a class="nav-link {{ request()->routeIs('fields.*') ? 'active' : '' }}" href="{{ route('fields.index') }}"><span class="nav-icon">◈</span> 分野・単元</a>
                    <a class="nav-link {{ request()->routeIs('study.*') ? 'active' : '' }}" href="{{ route('study.index') }}"><span class="nav-icon">◎</span> 復習カード</a>
                </nav>
                <div class="side-bottom">
                    <div class="side-tip">
                        <span class="tip-star">✳</span>
                        <strong>ひとことメモ</strong>
                        <p>意味がわからなくても大丈夫。まずは言葉を残して、あとから知識に変えていこう。</p>
                    </div>
                    <div class="profile">
                        <div class="avatar">{{ mb_substr(auth()->user()->name,0,1) }}</div>
                        <div class="profile-name"><strong>{{ auth()->user()->name }}</strong><small>マイノート</small></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="logout" type="submit" title="ログアウト" aria-label="ログアウト">↗</button>
                        </form>
                    </div>
                </div>
            </aside>
            <div class="main-column">
                <div class="topbar">
                    <div class="topbar-trail">MY NOTEBOOK <span>/</span> @yield('breadcrumb','単語ライブラリ')</div>
                    <div class="topbar-right"><span class="topbar-dot"></span> 自分のペースで、ひとつずつ <span class="topbar-sun">✺</span></div>
                </div>
                {{-- 成功・入力エラーの通知と各画面の本文を表示する。 --}}
                <main class="main-content">
                    @if(session('success'))
                    <div class="notice success" role="status"><span>✓</span>{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                    <div class="notice error" role="alert">
                        <span>!</span>
                        <div>
                            <strong>入力内容を確認してください。</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endif
                    {{-- 各画面の本文を共通レイアウトに差し込む。 --}}
                    @yield('content')
                </main>
                <footer class="main-footer">
                    MINTNOTE
                    <span>·</span>
                    LITTLE STEPS, BIG KNOWLEDGE.
                </footer>
            </div>
        </div>
    </body>
</html>
