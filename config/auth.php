<?php

// ログイン認証とパスワード再設定の設定。
return [
    // 認証に使うガードと、パスワードリセットの設定名。
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    // web ガードはセッションを使ってログイン状態を維持する。
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    // 認証対象のユーザーを User モデルから取得する。
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
    ],

    // パスワード再設定用トークンの保存場所・有効期間（分）・再発行間隔（秒）。
    // 設定の存在だけで再設定画面が提供されるわけではない。
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    // パスワード確認を要求し直すまでの時間（秒）。
    'password_timeout' => 10800,
];
