<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class BioskopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Admin
        User::firstOrCreate(
            ['email' => 'admin@bioskop.com'],
            [
                'name' => 'Admin Bioskop',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // 2. Data Dummy 10 Orang (User Penonton)
        $dummyUsers = [
            ['name' => 'Ikbar Putra', 'email' => 'ikbar@gmail.com'],
            ['name' => 'Nadia Miranti', 'email' => 'nadia@gmail.com'],
            ['name' => 'Faqih Rachman', 'email' => 'budi@gmail.com'],
            ['name' => 'Zihan Aulia', 'email' => 'zihan@gmail.com'],
            ['name' => 'Arjuna Haidar', 'email' => 'arjuna@gmail.com'],
            ['name' => 'Aurellia Kalila', 'email' => 'aurel@gmail.com'],
            ['name' => 'Dasya Kahfi', 'email' => 'dasya@gmail.com'],
            ['name' => 'Berlyana Avrilianti', 'email' => 'abel@gmail.com'],
            ['name' => 'Zahra Millan', 'email' => 'zahra@gmail.com'],
            ['name' => 'Aulia Ahzahra', 'email' => 'aulia@gmail.com'],
        ];

        $createdUsers = [];
        foreach ($dummyUsers as $u) {
            $createdUsers[] = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'user',
                ]
            );
        }

        // Ambil user pertama buat contoh transaksi dummy di bawah
        $user = $createdUsers[0];
    }
}