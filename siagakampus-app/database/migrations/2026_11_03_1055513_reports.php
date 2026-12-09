<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Duplicate migration retained for migration-history compatibility.
     * The canonical reports table is created by 2026_11_03_105513_reports.php.
     */
    public function up(): void
    {
        // No-op.
    }

    public function down(): void
    {
        // No-op: do not drop the canonical reports table.
    }
};
