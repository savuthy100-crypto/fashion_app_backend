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
        Schema::create('tb_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained('tb_orders')
                ->cascadeOnDelete();
            $table->foreignId('product_variant_id')
                ->nullable()
                ->constrained('tb_product_variants')
                ->nullOnDelete();
            $table->string('product_name');
            $table->string('size', 20);
            $table->string('color',50);
            $table->decimal('unit_price' ,10 ,2);
            $table->unsignedInteger('quantity');
            $table->decimal('line_total' ,10 ,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_order_items');
    }
};
