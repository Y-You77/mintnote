<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\StudyController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\WordController;
use Illuminate\Support\Facades\Route;

// ルートの読み方：Route::HTTPメソッド('URL', [Controller::class, '処理'])->name('名前');
// GET=画面取得 / POST=新規作成 / PUT=更新 / PATCH=部分更新 / DELETE=削除。
// name() で付けた名前は、Bladeの route('words.index') などから参照する。

// トップ（/）にアクセスすると単語一覧へ移動する。
Route::redirect('/', '/words');

// 【ゲスト用】ログイン前にだけ利用できるURLをまとめる。
Route::middleware('guest')->group(function () {
    // ログインフォームの表示と認証処理。throttle:10,1 は1分に10回の試行制限。
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');

    // ユーザー登録フォームの表示と新規アカウント作成。
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

// 【ログイン必須】auth が未ログインのリクエストを拒否する。
// {word}/{field}/{unit} はURLから受け取る対象ID。whereNumber() で数字のみに制限する。
Route::middleware('auth')->group(function () {
    // ログアウトはPOSTで受け付ける（GETアクセスで勝手にログアウトしない）。
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 【単語】一覧・登録画面・新規登録・詳細・編集・習熟度変更・削除。
    Route::get('/words', [WordController::class, 'index'])->name('words.index');
    Route::get('/words/new', [WordController::class, 'create'])->name('words.create');
    Route::post('/words', [WordController::class, 'store'])->name('words.store');
    Route::get('/words/{word}', [WordController::class, 'show'])->whereNumber('word')->name('words.show');
    Route::put('/words/{word}', [WordController::class, 'update'])->whereNumber('word')->name('words.update');
    Route::patch('/words/{word}/mastery', [WordController::class, 'mastery'])->whereNumber('word')->name('words.mastery');
    Route::delete('/words/{word}', [WordController::class, 'destroy'])->whereNumber('word')->name('words.destroy');

    // 【分野】管理画面・追加・編集・削除。
    Route::get('/fields', [FieldController::class, 'index'])->name('fields.index');
    Route::post('/fields', [FieldController::class, 'store'])->name('fields.store');
    Route::put('/fields/{field}', [FieldController::class, 'update'])->whereNumber('field')->name('fields.update');
    Route::delete('/fields/{field}', [FieldController::class, 'destroy'])->whereNumber('field')->name('fields.destroy');

    // 【単元】分野管理画面内のフォームから追加・編集・削除。
    Route::post('/units', [UnitController::class, 'store'])->name('units.store');
    Route::put('/units/{unit}', [UnitController::class, 'update'])->whereNumber('unit')->name('units.update');
    Route::delete('/units/{unit}', [UnitController::class, 'destroy'])->whereNumber('unit')->name('units.destroy');

    // 【学習】意味のある単語を復習カードとして表示する。
    Route::get('/study', [StudyController::class, 'index'])->name('study.index');
});
