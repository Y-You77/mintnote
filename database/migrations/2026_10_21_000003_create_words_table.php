<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// words: 各ユーザーが学習する単語・用語を保存する。
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            // 所有ユーザーの削除時には単語も削除する。
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // 分野や単元を削除しても単語は残し、分類だけNULLにする。
            $table->foreignId('field_id')->nullable()->constrained('fields')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();

            $table->string('term', 200);
            $table->text('meaning')->nullable();
            $table->text('example')->nullable();
            $table->text('memo')->nullable();
            // 1:まだ知らない、2:学習中、3:理解できた。
            $table->unsignedTinyInteger('mastery')->default(1);
            $table->timestamps();

            // 一覧・学習画面のユーザー別検索を効率化するインデックス。
            $table->index(['user_id', 'mastery']);
            $table->index(['user_id', 'field_id', 'unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};
