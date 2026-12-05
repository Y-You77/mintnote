<?php

// Bladeテンプレートの元ファイルとコンパイル済みファイルの保存先。
return [
    'paths' => [resource_path('views')],
    'compiled' => env(
        'VIEW_COMPILED_PATH',
        realpath(storage_path('framework/views')) ?: storage_path('framework/views')
    ),
];
