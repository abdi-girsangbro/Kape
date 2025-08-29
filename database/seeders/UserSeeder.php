<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        User::create([
            'username' => 'admin',
            'name' => 'admin',
            'email' => 'admin@sikegiatan.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'division_id' => 1, // Sekretariat
        ]);

        // Sample pengguna users
        $users = [
            [
                'username' => 'siti.nurhaliza',
                'name' => 'Siti Nurhaliza',
                'email' => 'siti@sikegiatan.com',
                'password' => Hash::make('password'),
                'role' => 'pengguna',
                'division_id' => 2, // Bidang Pemberdayaan
            ],
            [
                'username' => 'budi.setiawan',
                'name' => 'Budi Setiawan',
                'email' => 'budi@sikegiatan.com',
                'password' => Hash::make('password'),
                'role' => 'pengguna',
                'division_id' => 3, // Bidang Advokasi
            ],
            [
                'username' => 'maya.sari',
                'name' => 'Maya Sari',
                'email' => 'maya@sikegiatan.com',
                'password' => Hash::make('password'),
                'role' => 'pengguna',
                'division_id' => 4, // Bidang Komunikasi
            ],
            [
                'username' => 'andi.prasetyo',
                'name' => 'Andi Prasetyo',
                'email' => 'andi@sikegiatan.com',
                'password' => Hash::make('password'),
                'role' => 'pengguna',
                'division_id' => 5, // Bidang Keuangan
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}