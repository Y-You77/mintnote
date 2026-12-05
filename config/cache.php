<?php

// キャッシュの保存先と利用可能な方式。
return [
    // CACHE_STORE が未指定の場合はサーバー内のファイルを使用する。
    'default' => env('CACHE_STORE', 'file'),

    'stores' => [
        // array: リクエスト／実行中だけ保持する。主にテスト用。
        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],
        // file: storage/framework/cache/data 以下へ保存する。
        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],
        // database: DBテーブルを利用する。対応テーブルが必要。
        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => 'cache',
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => 'cache_locks',
        ],
    ],

    // 他のアプリのキャッシュと区別するための接頭辞。
    'prefix' => env('CACHE_PREFIX', 'mintnote_cache_'),
];
