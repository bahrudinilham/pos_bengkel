<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates transactions table for main transaction/invoice records.
     * Links to user (cashier), customer, vehicle, and primary mechanic.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // Format: INV-YYYYMMDD-XXXX
            $table->foreignId('user_id')->constrained()->onDelete('restrict'); // Cashier who processed
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('vehicle_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('mechanic_id')->nullable()->constrained()->onDelete('set null'); // Primary mechanic
            $table->decimal('subtotal', 15, 2)->default(0); // Total before discount
            $table->decimal('discount', 15, 2)->default(0); // Overall discount
            $table->decimal('tax', 15, 2)->default(0); // Tax amount (if applicable)
            $table->decimal('total', 15, 2)->default(0); // Final total
            $table->decimal('paid_amount', 15, 2)->default(0); // Amount paid by customer
            $table->decimal('change_amount', 15, 2)->default(0); // Change to return
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable(); // Transaction notes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
