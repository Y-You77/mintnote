<?php

// 時間のかかる処理をジョブとして実行するときの設定。
return [
    // sync: 登録したジョブをその場で実行する（ワーカーは不要）。
    'default' => env('QUEUE_CONNECTION', 'sync'),
    'connections' => [
        'sync' => [
            'driver' => 'sync',
        ],
        // database: jobsテーブルに保存し、別プロセスで処理する方式。
        'database' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => 'jobs',
            'queue' => 'default',
            'retry_after' => 90,
            'after_commit' => false,
        ],
    ],
    // 失敗したジョブを記録するテーブルの設定。
    'failed' => [
        'driver' => 'database-uuids',
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'failed_jobs',
    ],
];
