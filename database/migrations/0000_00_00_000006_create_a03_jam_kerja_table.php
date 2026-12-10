<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('a03_jam_kerja', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jam_kerja');
            $table->time('waktu_mulai');
            $table->time('waktu_pulang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('a03_jam_kerja');
    }
};
