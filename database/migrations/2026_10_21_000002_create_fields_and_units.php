<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// fields（分野）とunits（単元）のテーブルを作成する。
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            // 所有ユーザーが消えたら、そのユーザーの分野も削除する。
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('color', 20)->default('mint');
            $table->timestamps();
            // 同じユーザー内で分野名の重複を防ぐ。
            $table->unique(['user_id', 'name']);
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // 親分野が消えたら、単元も削除する。
            $table->foreignId('field_id')->constrained('fields')->cascadeOnDelete();
            $table->string('name', 100);
            $table->timestamps();
            // 同じ分野内で単元名の重複を防ぐ。
            $table->unique(['field_id', 'name']);
        });
    }

    public function down(): void
    {
        // 外部キーの依存関係を考慮し、子テーブルから削除する。
        Schema::dropIfExists('units');
        Schema::dropIfExists('fields');
    }
};
