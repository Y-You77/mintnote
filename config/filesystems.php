<?php

// ファイルアップロードなどで利用するストレージの設定。
return [
    // 明示しない場合は private なローカル保存先を利用する。
    'default' => 'local',
    'disks' => [
        // 外部公開しないファイル用の保存領域。
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => false,
            'throw' => false,
        ],
        // 公開ファイル用の保存領域。利用時には公開リンクの管理にも注意する。
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
            'throw' => false,
        ],
    ],
    // php artisan storage:link が作成する公開ディレクトリへのリンク。
    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],
];
