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
    Schema::create('sentiment_results', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('comment_id');
        $table->enum('sentiment', ['positif', 'negatif', 'netral']);
        $table->float('prob_positif')->default(0);
        $table->float('prob_negatif')->default(0);
        $table->float('prob_netral')->default(0);
        $table->timestamp('analyzed_at')->nullable()->useCurrent();

        $table->foreign('comment_id')
              ->references('id')
              ->on('sentiment_comments')
              ->onDelete('cascade');
    });
}
    /**
     * Reverse the migrations.
     */
public function down(): void
{
    Schema::dropIfExists('sentiment_results');
}
};
