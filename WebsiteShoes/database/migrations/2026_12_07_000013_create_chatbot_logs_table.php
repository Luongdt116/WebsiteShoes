<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            // Nullable because the finalized flow stores history only for signed-in users.
            $table->string('session_token', 100)->nullable();
            $table->string('need_type', 50);
            $table->decimal('foot_length_cm', 4, 1);
            $table->decimal('price_min', 12, 0)->nullable();
            $table->decimal('price_max', 12, 0)->nullable();
            $table->json('suggested_product_ids');
            $table->text('ai_reply')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'created_at'], 'chatbot_logs_user_created_index');
            $table->index('session_token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_logs');
    }
};
