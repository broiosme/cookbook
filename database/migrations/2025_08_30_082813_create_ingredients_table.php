<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/2025_08_30_000002_create_ingredients_table.php
return new class extends Migration {
  public function up(): void {
    Schema::create('ingredients', function (Blueprint $table) {
      $table->id();
      $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
      $table->string('name');
      $table->string('quantity')->nullable(); // "2 sdm", "200g"
      $table->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('ingredients'); }
};
