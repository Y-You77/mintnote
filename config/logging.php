<?php

// Laravelのログ出力先と出力レベルを設定する。
return [
    // コンテナでは標準エラー出力（docker compose logs から確認可能）を利用する。
    'default' => env('LOG_CHANNEL', 'stderr'),
    'channels' => [
        'stderr' => [
            'driver' => 'monolog',
            'handler' => Monolog\Handler\StreamHandler::class,
            'with' => ['stream' => 'php://stderr'],
            'level' => env('LOG_LEVEL', 'debug'),
        ],
        // 1つのログファイルに記録する方式。現在の既定値ではない。
        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
        ],
    ],
];
