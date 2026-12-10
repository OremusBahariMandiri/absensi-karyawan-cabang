<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('a02_lokasi_kerja', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->foreignId('perusahaan_id')->constrained('a01_perusahaan')->cascadeOnDelete();
            $table->text('alamat')->nullable();
            $table->unsignedInteger('radius_meter')->default(100)
                ->comment('Radius maksimal absensi dalam meter dari titik lokasi kerja');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('a02_lokasi_kerja');
    }
};
