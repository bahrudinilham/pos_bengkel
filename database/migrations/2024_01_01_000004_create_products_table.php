<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates products table for spare parts inventory.
     * Includes stock tracking and low stock alert threshold.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->string('name');
            $table->string('sku')->unique(); // Stock Keeping Unit
            $table->integer('stock_quantity')->default(0);
            $table->decimal('buy_price', 12, 2)->default(0); // Purchase price
            $table->decimal('sell_price', 12, 2)->default(0); // Selling price
            $table->integer('min_stock')->default(5); // Low stock alert threshold
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
