<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom sudah dibuat sebagai string(50) pada migrasi awal.
    }

    public function down(): void
    {
        // No-op.
    }
};
