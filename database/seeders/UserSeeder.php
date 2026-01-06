<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Data nama untuk generate
        $firstNames = ['Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gunawan', 'Hesti', 'Indra', 'Juli', 
                      'Kusuma', 'Lestari', 'Maman', 'Nur', 'Opan', 'Puji', 'Rina', 'Sukirman', 'Tati', 'Ujang'];
        $lastNames = ['Santoso', 'Prasetyo', 'Lestari', 'Anggraini', 'Wahyudi', 'Sari', 'Setiawan', 'Purnama', 
                     'Kurniawan', 'Susanti', 'Dewi', 'Wati', 'Suherman', 'Hayati', 'Sopandi', 'Astuti', 'Melati', 
                     'Hadi', 'Rohayati', 'Suryana'];

        $roles = ['superadmin', 'petugas', 'warga'];
        $roleDistribution = [
            'superadmin' => 1,    // 1 superadmin
            'petugas' => 20,      // 20 petugas
            'warga' => 79         // 79 warga
        ];

        $createdCount = 0;

        // 1. Super Admin
        User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@layanan.id',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ]);
        $createdCount++;

        // 2. Generate Petugas (20)
        for ($i = 1; $i <= 20; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $name = "{$firstName} {$lastName}";
            $email = strtolower(str_replace(' ', '.', $name)) . $i . '@layanan.id';
            
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'petugas',
                'email_verified_at' => now(),
            ]);
            $createdCount++;
        }

        // 3. Generate Warga (79)
        for ($i = 1; $i <= 79; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $name = "{$firstName} {$lastName}";
            $email = strtolower(str_replace(' ', '.', $name)) . ($i + 100) . '@gmail.com';
            
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password123'),
                'role' => 'warga',
                'email_verified_at' => now(),
            ]);
            $createdCount++;
        }

        echo "✅ Created {$createdCount} users\n";
    }
}