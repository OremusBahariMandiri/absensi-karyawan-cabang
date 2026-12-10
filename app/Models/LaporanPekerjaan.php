<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'b01_absensi_id',
    'user_id',
    'tanggal',
    'judul_pekerjaan',
    'deskripsi_pekerjaan',
])]
class LaporanPekerjaan extends Model
{
    protected $table = 'b02_laporan_pekerjaan';

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function absensi(): BelongsTo
    {
        return $this->belongsTo(Absensi::class, 'b01_absensi_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
