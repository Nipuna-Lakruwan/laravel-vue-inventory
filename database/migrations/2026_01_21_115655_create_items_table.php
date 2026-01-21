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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Item identifier for inventory tracking
            $table->string('unit'); // Measurement unit: kilogram, meter, centimeter, or pieces
            $table->decimal('quantity', 10, 2)->default(0); // Current stock level with decimal precision for fractional quantities
            $table->timestamps(); // Audit trail timestamps for record creation and modification
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
