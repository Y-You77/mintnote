<?php

// メール送信が必要になった場合に使用する接続設定。
return [
    'default' => env('MAIL_MAILER', 'smtp'),
    'mailers' => [
        // SMTPサーバーを使う設定。認証情報は .env で管理する。
        'smtp' => [
            'transport' => 'smtp',
            'host' => env('MAIL_HOST', 'mailpit'),
            'port' => (int) env('MAIL_PORT', 1025),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ],
        // 実際には送信せず、メール内容をログに記録する方式。
        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],
    ],
    // 差出人として表示するメールアドレスと名前。
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@mintnote.test'),
        'name' => env('MAIL_FROM_NAME', 'Mintnote'),
    ],
];
