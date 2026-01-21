<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Convert ENUM to VARCHAR safely
        DB::statement("ALTER TABLE milestones MODIFY COLUMN status VARCHAR(50) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to ENUM with original values
        DB::statement("ALTER TABLE milestones MODIFY COLUMN status ENUM('on track', 'delayed') NOT NULL");
    }
};
