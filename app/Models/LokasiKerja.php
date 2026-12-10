<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nama_lokasi', 'perusahaan_id', 'alamat', 'latitude', 'longitude', 'radius_meter', 'zona_waktu'])]
class LokasiKerja extends Model
{
    use HasFactory;

    protected $table = 'a02_lokasi_kerja';

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public static function opsiZonaWaktu(): array
    {
        return [
            'Asia/Jakarta' => 'WIB (Jakarta, Sumatera, Jawa, Kalimantan Barat/Tengah)',
            'Asia/Makassar' => 'WITA (Bali, NTB, NTT, Kalimantan lainnya, Sulawesi)',
            'Asia/Jayapura' => 'WIT (Maluku, Papua)',
        ];
    }

    public function labelZonaWaktu(): string
    {
        return match ($this->zona_waktu) {
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => 'WIB',
        };
    }
}
