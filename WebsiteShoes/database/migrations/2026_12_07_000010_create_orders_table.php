<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('recipient_name', 150);
            $table->string('recipient_phone', 20);
            $table->string('shipping_address', 255);
            $table->enum('payment_method', ['cod', 'bank_transfer']);
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->enum('order_status', ['pending', 'shipping', 'completed', 'cancelled'])->default('pending');
            $table->decimal('total_amount', 12, 0);
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'orders_user_created_index');
            $table->index('order_status');
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
