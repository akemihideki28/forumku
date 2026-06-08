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
        Schema::create('sentiment_comments', function (Blueprint $table) {
            $table->id();
            $table->string('reddit_id', 20)->unique();
            $table->string('subreddit', 100);
            $table->text('post_title')->nullable();
            $table->string('author', 100)->nullable();
            $table->text('comment_body');
            $table->integer('score')->default(0);
            $table->timestamp('fetched_at')->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
 public function down(): void
    {
        Schema::dropIfExists('sentiment_comments');
    }
};
