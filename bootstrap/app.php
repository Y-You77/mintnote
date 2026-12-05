<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// Laravelアプリを組み立て、ルート・ミドルウェア・例外処理を登録する。
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // ブラウザ向けのURLとコンソールコマンドの定義先。
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        // ヘルスチェック用のエンドポイント。
        health: '/up'
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // 未ログインならログイン画面、ログイン済みなら単語一覧へ誘導する。
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/words');
    })
    // 独自の例外処理は定義していない（Laravelの標準動作を使う）。
    ->withExceptions(function (Exceptions $exceptions): void {
    })
    ->create();
