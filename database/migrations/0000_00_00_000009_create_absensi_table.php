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
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');

            // Snapshot acuan jam kerja & lokasi kerja pada saat absen dibuat,
            // supaya histori tidak berubah kalau master datanya diedit kemudian.
            $table->foreignId('jam_kerja_id')->nullable()->constrained('a03_jam_kerja')->nullOnDelete();
            $table->foreignId('lokasi_kerja_id')->nullable()->constrained('a02_lokasi_kerja')->nullOnDelete();

            $table->dateTime('checkin_at')->nullable();
            $table->decimal('checkin_latitude', 10, 7)->nullable();
            $table->decimal('checkin_longitude', 10, 7)->nullable();
            $table->unsignedInteger('checkin_jarak_meter')->nullable();
            $table->string('checkin_foto')->nullable();
            $table->enum('checkin_status', ['tepat_waktu', 'terlambat'])->nullable();

            $table->dateTime('checkout_at')->nullable();
            $table->decimal('checkout_latitude', 10, 7)->nullable();
            $table->decimal('checkout_longitude', 10, 7)->nullable();
            $table->unsignedInteger('checkout_jarak_meter')->nullable();
            $table->string('checkout_foto')->nullable();
            $table->enum('checkout_status', ['tepat_waktu', 'pulang_cepat'])->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
