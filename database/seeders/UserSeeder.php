<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Role::where('name', 'Super Admin')->first();

        User::firstOrCreate(
            ['nrk' => '00000001'],
            [
                'nama_karyawan' => 'Administrator',
                'email' => 'admin@oremus.test',
                'password' => Hash::make('password'),
                'departemen' => 'Head Office',
                'jabatan' => 'Administrator',
                'wilayah_kerja' => 'Pusat',
                'role_id' => $superAdmin?->id,
            ]
        );
    }
}
