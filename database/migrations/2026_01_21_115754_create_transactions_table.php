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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->onDelete('cascade'); // Foreign key relationship with referential integrity enforcement
            $table->enum('type', ['add', 'deduct']); // Transaction classification: stock addition or deduction
            $table->decimal('amount', 10, 2); // Quantity transferred in the transaction with decimal precision
            $table->string('reason')->nullable(); // Optional contextual information for audit purposes
            $table->timestamps(); // Transaction timestamp for chronological audit trail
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
