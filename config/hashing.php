<?php

// パスワードを一方向にハッシュ化する際の設定。
return [
    'driver' => 'bcrypt',
    'bcrypt' => [
        // 計算コスト。値が大きいほど計算負荷が高い。
        'rounds' => (int) env('BCRYPT_ROUNDS', 12),
        // bcryptハッシュの形式を検証する。
        'verify' => true,
        'limit' => null,
    ],
    // ログイン時、必要に応じて新しい設定でハッシュを作り直す。
    'rehash_on_login' => true,
];
