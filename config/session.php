<?php

// ログイン状態を維持するセッションの保存先とCookie属性。
return [
    // セッションの保存方式と有効時間（分）。詳細な値は .env が優先される。
    'driver' => env('SESSION_DRIVER', 'file'),
    'lifetime' => (int) env('SESSION_LIFETIME', 120),
    'expire_on_close' => false,

    // セッションデータの暗号化と、file方式での保存先。
    'encrypt' => (bool) env('SESSION_ENCRYPT', false),
    'files' => storage_path('framework/sessions'),

    // database方式で使用する接続先・テーブル、キャッシュを使う場合の保存先。
    'connection' => env('SESSION_CONNECTION'),
    'table' => 'sessions',
    'store' => env('SESSION_STORE'),

    // セッションの期限切れデータを確率的に削除する（2/100）。
    'lottery' => [2, 100],

    // ブラウザへ保存するCookieの名前と有効なパス・ドメイン。
    'cookie' => env('SESSION_COOKIE', 'mintnote_session'),
    'path' => '/',
    'domain' => env('SESSION_DOMAIN'),

    // secure=trueならHTTPS接続時にのみCookieを送信する。公開時に要確認。
    'secure' => env('SESSION_SECURE_COOKIE'),
    // JavaScriptからCookieを直接読み取れないようにする。
    'http_only' => true,
    // 他サイト経由のリクエストにCookieを送る条件を制限する。
    'same_site' => 'lax',
    'partitioned' => false,
];
