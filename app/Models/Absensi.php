<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'tanggal',
    'jam_kerja_id',
    'lokasi_kerja_id',
    'checkin_at',
    'checkin_latitude',
    'checkin_longitude',
    'checkin_jarak_meter',
    'checkin_foto',
    'checkin_status',
    'checkout_at',
    'checkout_latitude',
    'checkout_longitude',
    'checkout_jarak_meter',
    'checkout_foto',
    'checkout_status',
])]
class Absensi extends Model
{
    protected $table = 'b01_absensi';

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'checkin_at' => 'datetime',
            'checkout_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jamKerja(): BelongsTo
    {
        return $this->belongsTo(JamKerja::class);
    }

    public function lokasiKerja(): BelongsTo
    {
        return $this->belongsTo(LokasiKerja::class);
    }

    public function laporanPekerjaan(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LaporanPekerjaan::class, 'b01_absensi_id');
    }

    public function sudahCheckin(): bool
    {
        return ! is_null($this->checkin_at);
    }

    public function sudahCheckout(): bool
    {
        return ! is_null($this->checkout_at);
    }
}
