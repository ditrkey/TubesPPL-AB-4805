<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Legacy duplicate inventory migration.
     * Canonical inventory tables are created by
     * 2026_11_03_001_create_inventory_tables.php.
     */
    public function up(): void
    {
        // No-op.
    }

    public function down(): void
    {
        // No-op: do not drop canonical inventory tables.
    }
};
