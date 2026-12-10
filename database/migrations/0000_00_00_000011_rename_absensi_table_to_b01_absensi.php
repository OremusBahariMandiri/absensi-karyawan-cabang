<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('absensi', 'b01_absensi');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('b01_absensi', 'absensi');
    }
};
