<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            // Product rows are soft-deleted; hard deletion must not remove variant history.
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('size', 20);
            $table->string('variant_sku', 60)->unique();
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->timestamps();

            $table->unique(['product_id', 'size'], 'product_variants_product_size_unique');
            $table->index('size');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
