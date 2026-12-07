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
        Schema::create('tb_product_variants', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('product_id')
                ->constrained('tb_products')
                ->restrictOnDelete();

            $table->string('size', 20);
            $table->string('color', 50);

            $table->unsignedInteger('stock')->default(0);

            $table->timestamps();

            $table->unique(
                ['product_id', 'size', 'color'],
                'product_size_color_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_product_variants');
    }
};
