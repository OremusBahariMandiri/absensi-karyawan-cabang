<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_perusahaan', 'singkatan', 'keterangan', 'status'])]
class Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'a01_perusahaan';

    public function lokasiKerja(): HasMany
    {
        return $this->hasMany(LokasiKerja::class);
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
