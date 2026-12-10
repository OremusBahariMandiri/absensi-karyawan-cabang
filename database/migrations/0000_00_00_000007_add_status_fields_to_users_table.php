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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('jam_kerja_id')->nullable()->after('lokasi_kerja_id')->constrained('a03_jam_kerja')->nullOnDelete();
            $table->boolean('lokasi_kerja_fleksibel')->default(false)->after('jam_kerja_id');
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif')->after('lokasi_kerja_fleksibel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('jam_kerja_id');
            $table->dropColumn(['lokasi_kerja_fleksibel', 'status']);
        });
    }
};
