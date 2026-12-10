<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nama_jam_kerja', 'waktu_mulai', 'waktu_pulang'])]
class JamKerja extends Model
{
    use HasFactory;

    protected $table = 'a03_jam_kerja';

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime:H:i',
            'waktu_pulang' => 'datetime:H:i',
        ];
    }
}
