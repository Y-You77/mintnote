<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('fields',function(Blueprint $table){
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->string('name',80); $table->string('color',20)->default('mint');
   $table->timestamps(); $table->unique(['user_id','name']);
  });
  Schema::create('units',function(Blueprint $table){
   $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
   $table->foreignId('field_id')->constrained('fields')->cascadeOnDelete();
   $table->string('name',100); $table->timestamps(); $table->unique(['field_id','name']);
  });
 }
 public function down():void {Schema::dropIfExists('units'); Schema::dropIfExists('fields');}
};
