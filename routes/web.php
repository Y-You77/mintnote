<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\StudyController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\WordController;
use Illuminate\Support\Facades\Route;

// トップページから単語一覧に移動する。
Route::redirect('/', '/words');

// 未ログイン時に利用できる認証画面をまとめる。
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

// 単語・分類・復習の操作にはログインを要求する。
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    // 単語の一覧・登録・詳細・更新・削除を受け付ける。
    Route::get('/words', [WordController::class, 'index'])->name('words.index');
    Route::get('/words/new', [WordController::class, 'create'])->name('words.create');
    Route::post('/words', [WordController::class, 'store'])->name('words.store');
    Route::get('/words/{word}', [WordController::class, 'show'])->whereNumber('word')->name('words.show');
    Route::put('/words/{word}', [WordController::class, 'update'])->whereNumber('word')->name('words.update');
    Route::patch('/words/{word}/mastery', [WordController::class, 'mastery'])->whereNumber('word')->name('words.mastery');
    Route::delete('/words/{word}', [WordController::class, 'destroy'])->whereNumber('word')->name('words.destroy');
    // 分野と、その分野に属する単元を管理する。
    Route::get('/fields', [FieldController::class, 'index'])->name('fields.index');
    Route::post('/fields', [FieldController::class, 'store'])->name('fields.store');
    Route::put('/fields/{field}', [FieldController::class, 'update'])->whereNumber('field')->name('fields.update');
    Route::delete('/fields/{field}', [FieldController::class, 'destroy'])->whereNumber('field')->name('fields.destroy');
    Route::post('/units', [UnitController::class, 'store'])->name('units.store');
    Route::put('/units/{unit}', [UnitController::class, 'update'])->whereNumber('unit')->name('units.update');
    Route::delete('/units/{unit}', [UnitController::class, 'destroy'])->whereNumber('unit')->name('units.destroy');
    Route::get('/study', [StudyController::class, 'index'])->name('study.index');
});
