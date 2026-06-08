<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up(): void
    {
        Schema::create('lexicon', function (Blueprint $table) {
            $table->id();
            $table->string('word', 100)->unique();
            $table->enum('sentiment', ['positif', 'negatif', 'netral']);
            $table->float('weight')->default(1);
            $table->enum('language', ['id', 'en'])->default('id');
        });
    }

    /**
     * Reverse the migrations.
     */
   public function down(): void
    {
        Schema::dropIfExists('lexicon');
    }
};
