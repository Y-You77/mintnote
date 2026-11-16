<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('words',function(Blueprint $table){
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->foreignId('field_id')->nullable()->constrained('fields')->nullOnDelete();
   $table->foreignId('unit_id')->nullable()->constrained('units')->nullOnDelete();
   $table->string('term',200); $table->text('meaning')->nullable();
   $table->text('example')->nullable(); $table->text('memo')->nullable();
   $table->unsignedTinyInteger('mastery')->default(1); $table->timestamps();
   $table->index(['user_id','mastery']); $table->index(['user_id','field_id','unit_id']);
  });
 }
 public function down(): void {Schema::dropIfExists('words');}
};
