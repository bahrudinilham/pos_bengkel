<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates vehicles table linked to customers.
     * License plate (plat nomor) is unique for service history tracking.
     */
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('license_plate')->unique(); // Plat Nomor - unique identifier
            $table->string('brand'); // Honda, Yamaha, Suzuki, etc.
            $table->string('model'); // Vario, Beat, Mio, etc.
            $table->string('year')->nullable(); // Manufacturing year
            $table->string('color')->nullable();
            $table->text('notes')->nullable(); // Additional notes about the vehicle
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
