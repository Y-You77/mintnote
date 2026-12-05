<?php

use Illuminate\Support\Facades\Artisan;

// php artisan mintnote:hello で起動確認用のメッセージを表示する。
Artisan::command('mintnote:hello', function () {
    $this->info('Mintnote is ready!');
});
