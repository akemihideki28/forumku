<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_sanctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('issued_by')->constrained('users')->onDelete('cascade');

            // mute, ban_temporary, ban_permanent
            $table->enum('type', ['mute', 'ban_temporary', 'ban_permanent']);

            $table->text('reason');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('expires_at')->nullable(); // null = permanen
            $table->boolean('is_active')->default(true);

            // khusus ban_permanent: kapan akun dihapus otomatis (7 hari kemudian)
            $table->timestamp('scheduled_deletion_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'is_active']);
            $table->index(['type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_sanctions');
    }
};