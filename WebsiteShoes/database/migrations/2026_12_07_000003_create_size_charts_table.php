<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('size_charts', function (Blueprint $table) {
            $table->id();
            $table->string('chart_key', 30);
            $table->string('size_label', 20);
            $table->string('reference_value', 30)->nullable();
            $table->decimal('reference_min', 5, 2);
            $table->decimal('reference_max', 5, 2);
            $table->unsignedInteger('sort_order')->default(0);

            $table->foreign('chart_key')
                ->references('chart_key')
                ->on('size_chart_groups')
                ->cascadeOnDelete();

            $table->index(['chart_key', 'reference_min', 'reference_max'], 'size_charts_lookup_index');
            $table->index(['chart_key', 'sort_order'], 'size_charts_order_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('size_charts');
    }
};
