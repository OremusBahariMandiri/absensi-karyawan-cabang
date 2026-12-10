<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'nama_karyawan',
    'nrk',
    'email',
    'password',
    'departemen',
    'jabatan',
    'wilayah_kerja',
    'perusahaan_id',
    'lokasi_kerja_id',
    'jam_kerja_id',
    'lokasi_kerja_fleksibel',
    'status',
    'role_id',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'lokasi_kerja_fleksibel' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function lokasiKerja(): BelongsTo
    {
        return $this->belongsTo(LokasiKerja::class);
    }

    public function jamKerja(): BelongsTo
    {
        return $this->belongsTo(JamKerja::class);
    }

    public function hasRole(string $roleName): bool
    {
        return $this->role?->name === $roleName;
    }

    public function hasPermission(string $permissionName): bool
    {
        return $this->role?->permissions->contains('name', $permissionName) ?? false;
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
