<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('a02_lokasi_kerja', function (Blueprint $table) {
            $table->string('zona_waktu')->default('Asia/Jakarta')->after('radius_meter');
        });
    }

    public function down(): void
    {
        Schema::table('a02_lokasi_kerja', function (Blueprint $table) {
            $table->dropColumn('zona_waktu');
        });
    }
};
