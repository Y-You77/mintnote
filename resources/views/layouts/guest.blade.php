<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="theme-color" content="#edfaf8">
        <title>@yield('title') · Mintnote</title>
        <link rel="stylesheet" href="{{ asset('assets/app.css') }}">
    </head>
    {{-- ログインと新規登録で共通のレイアウトを表示する。 --}}
    {{-- 未ログイン画面の共通レイアウト。ログインと新規登録で使う。 --}}
    <body class="guest-body">
        <div class="guest-wrap">
            <div class="guest-art">
                <div class="art-brand">✳ mintnote</div>
                <div class="art-graphic">
                    <span class="art-paper art-paper-1">network<br><span>ネットワーク</span></span>
                    <span class="art-paper art-paper-2">knowledge<br><span>知識</span></span>
                    <span class="art-paper art-paper-3">grow! ♡</span>
                </div>
                <div class="art-copy">
                    <span class="art-eyebrow">YOUR LITTLE KNOWLEDGE GARDEN</span>
                    <h1>知らない言葉を、<br>知っている言葉へ。</h1>
                    <p>意味は、あとからでいい。<br>ひらめいた単語をストックして、自分だけの学びを育てよう。</p>
                </div>
            </div>
            <div class="guest-panel">
                <div class="guest-panel-inner">
                    <div class="guest-mobile-brand">✳ mintnote</div>
                    @yield('content')
                </div>
            </div>
        </div>
    </body>
</html>
