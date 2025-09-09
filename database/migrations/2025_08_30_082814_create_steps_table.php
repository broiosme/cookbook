<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/2025_08_30_000003_create_steps_table.php
return new class extends Migration {
  public function up(): void {
    Schema::create('steps', function (Blueprint $table) {
      $table->id();
      $table->foreignId('recipe_id')->constrained()->cascadeOnDelete();
      $table->unsignedSmallInteger('step_number');
      $table->text('instruction');
      $table->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('steps'); }
};

