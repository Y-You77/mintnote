<?php

// アプリ全体の基本設定。env('名前', '初期値') は .env の値を優先し、未設定なら初期値を使う。
return [
    // アプリ名・実行環境・エラー詳細の表示。公開環境では APP_DEBUG=false にする。
    'name' => env('APP_NAME', 'Mintnote'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),

    // サイトのURLと、日付・時刻を扱うタイムゾーン。
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Tokyo'),

    // 画面の言語、翻訳がない場合の言語、テスト用ダミーデータの言語。
    'locale' => env('APP_LOCALE', 'ja'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
    'faker_locale' => env('APP_FAKER_LOCALE', 'ja_JP'),

    // Cookieなどの暗号化に使うアプリ鍵。実際の鍵は .env に置き、公開しない。
    'key' => env('APP_KEY'),
    'cipher' => 'AES-256-CBC',

    // メンテナンスモードの状態をファイルで管理する。
    'maintenance' => ['driver' => 'file'],
];
