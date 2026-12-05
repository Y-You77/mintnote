<?php

// Eloquent が使用するデータベース接続先の設定。
return [
    // 本番・ローカルでは通常 MySQL、テストでは phpunit.xml で SQLite を指定する。
    'default' => env('DB_CONNECTION', 'mysql'),

    'connections' => [
        // sqlite: 軽量DB。:memory: を指定すればメモリ上でテストできる。
        'sqlite' => [
            'driver' => 'sqlite',
            'url' => env('DB_URL'),
            'database' => env('DB_DATABASE', database_path('database.sqlite')),
            'prefix' => '',
            'foreign_key_constraints' => true,
        ],

        // mysql: Docker Compose の db サービスなどへ接続する。
        'mysql' => [
            'driver' => 'mysql',
            'url' => env('DB_URL'),
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'mintnote'),
            'username' => env('DB_USERNAME', 'mintnote'),
            // 実際のパスワードは .env から受け取る（Gitに登録しない）。
            'password' => env('DB_PASSWORD', ''),
            'unix_socket' => env('DB_SOCKET', ''),
            // 日本語などの文字を保存できるUnicode文字コードを使用する。
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            // 証明書のパスが指定された場合はMySQLのTLS接続オプションに渡す。
            'options' => extension_loaded('pdo_mysql')
                ? array_filter([PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA')])
                : [],
        ],
    ],

    // テーブル構造の変更（migration）をどこまで実行したかを記録する。
    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],
];
