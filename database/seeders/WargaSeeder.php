<?php

namespace Database\Seeders;

use App\Models\Warga;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class WargaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $agamaList = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
        $pekerjaanList = ['PNS', 'Wiraswasta', 'Pedagang', 'Petani', 'Nelayan', 'Karyawan Swasta', 
                         'Guru', 'Dokter', 'Perawat', 'Supir', 'Buruh', 'Ibu Rumah Tangga'];

        // Buat data warga sesuai dengan struktur tabel
        for ($i = 0; $i < 100; $i++) {
            $gender = $faker->randomElement(['L', 'P']);
            $firstName = $faker->firstName($gender == 'L' ? 'male' : 'female');
            $lastName = $faker->lastName();
            
            Warga::create([
                'no_ktp' => $faker->unique()->numerify('################'), // 16 digit
                'nama' => $firstName . ' ' . $lastName,
                'jenis_kelamin' => $gender,
                'agama' => $agamaList[array_rand($agamaList)],
                'pekerjaan' => $pekerjaanList[array_rand($pekerjaanList)],
                'telp' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                // Kolom-kolom berikut TIDAK ADA dalam struktur tabel Anda:
                // 'tempat_lahir', 'tanggal_lahir', 'alamat', 
                // 'status_kawin', 'kewarganegaraan', 'user_id'
            ]);
        }

        echo "✅ Created " . Warga::count() . " warga data\n";
    }
}