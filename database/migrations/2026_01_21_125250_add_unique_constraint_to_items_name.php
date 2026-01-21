<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add unique constraint to items.name column.
     * Prevents duplicate inventory items and enforces data integrity.
     */
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->unique('name');
        });
    }

    /**
     * Remove unique constraint from items.name column.
     * Rollback operation for migration reversal.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });
    }
};
