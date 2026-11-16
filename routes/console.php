<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('mintnote:hello', function () { $this->info('Mintnote is ready!'); });
