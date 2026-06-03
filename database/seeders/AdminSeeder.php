<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed akun admin default KSP-DGRJ.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ksp-dgrj.com'],
            [
                'name'     => 'Administrator KSP-DGRJ',
                'email'    => 'admin@ksp-dgrj.com',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'ketua@ksp-dgrj.com'],
            [
                'name'     => 'Ketua KSP Dwi Gayatri Reswara Jaya',
                'email'    => 'ketua@ksp-dgrj.com',
                'password' => Hash::make('password'),
                'role'     => 'ketua',
            ]
        );
    }
}
