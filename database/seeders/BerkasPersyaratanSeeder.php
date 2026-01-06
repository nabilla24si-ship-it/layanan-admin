<?php

namespace Database\Seeders;

use App\Models\BerkasPersyaratan;
use App\Models\PermohonanSurat;
use Illuminate\Database\Seeder;

class BerkasPersyaratanSeeder extends Seeder
{
    public function run(): void
    {
        $permohonanList = PermohonanSurat::all();
        $namaBerkasList = ['KTP', 'Kartu Keluarga', 'Surat Pengantar RT', 'Surat Keterangan Kerja', 
                          'Slip Gaji', 'Foto 3x4', 'Akte Kelahiran', 'Surat Nikah', 'Ijazah', 
                          'Surat Keterangan Dokter'];

        $berkasCount = 0;

        foreach ($permohonanList as $permohonan) {
            // Setiap permohonan punya 1-4 berkas
            $jumlahBerkas = rand(1, 4);
            
            for ($i = 1; $i <= $jumlahBerkas; $i++) {
                $namaBerkas = $namaBerkasList[array_rand($namaBerkasList)];
                
                BerkasPersyaratan::create([
                    'permohonan_id' => $permohonan->permohonan_id,
                    'nama_berkas' => $namaBerkas . ' - ' . $permohonan->nomor_pemohonan,
                    'valid' => rand(0, 1) == 1, // 50% chance valid
                    'created_at' => $permohonan->created_at->addHours($i),
                ]);
                
                $berkasCount++;
            }
        }

        echo "✅ Created {$berkasCount} berkas persyaratan\n";
    }
}