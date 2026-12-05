<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// users: ログインに使用するアカウント情報を保存する。
return new class extends Migration
{
    public function up(): void
    {
        // マイグレーション適用時にusersテーブルを作成する。
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email')->unique();
            // パスワードのハッシュ値を保存する（平文は保存しない）。
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // マイグレーションを戻すときにテーブルを削除する。
        Schema::dropIfExists('users');
    }
};
