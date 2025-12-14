<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates transaction_items table for line items (products and services).
     * Uses item_type to distinguish between product and service entries.
     * Stores snapshot of item name and price at transaction time.
     */
    public function up(): void
    {
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
            $table->enum('item_type', ['product', 'service']); // Type of item
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('mechanic_id')->nullable()->constrained()->onDelete('set null'); // Per-item mechanic
            $table->string('item_name'); // Snapshot of name at transaction time
            $table->decimal('unit_price', 12, 2); // Price at transaction time
            $table->integer('quantity')->default(1);
            $table->decimal('discount', 12, 2)->default(0); // Per-item discount
            $table->decimal('subtotal', 15, 2); // (unit_price * quantity) - discount
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
    }
};
