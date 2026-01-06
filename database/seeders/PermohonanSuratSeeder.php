<?php

namespace Database\Seeders;

use App\Models\PermohonanSurat;
use App\Models\Warga;
use App\Models\JenisSurat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PermohonanSuratSeeder extends Seeder
{
    public function run(): void
    {
        echo "🔍 Checking dependencies for PermohonanSuratSeeder...\n";
        
        // Cek apakah ada data warga dan jenis surat
        $wargaCount = Warga::count();
        $jenisSuratCount = JenisSurat::count();
        
        if ($wargaCount === 0) {
            echo "❌ Seeder PermohonanSurat membutuhkan data Warga!\n";
            echo "   Jalankan: php artisan db:seed --class=WargaSeeder\n";
            return;
        }
        
        if ($jenisSuratCount === 0) {
            echo "❌ Seeder PermohonanSurat membutuhkan data JenisSurat!\n";
            echo "   Jalankan: php artisan db:seed --class=JenisSuratSeeder\n";
            return;
        }
        
        echo "✅ Found {$wargaCount} warga and {$jenisSuratCount} jenis surat\n";
        
        $wargaList = Warga::all();
        $jenisSuratList = JenisSurat::all();
        $statusList = ['draft', 'diajukan', 'diproses', 'selesai', 'ditolak'];
        
        echo "🔄 Creating permohonan surat...\n";
        
        // Generate permohonan
        for ($i = 1; $i <= 50; $i++) {
            try {
                $warga = $wargaList->random();
                $jenisSurat = $jenisSuratList->random();
                $status = $statusList[array_rand($statusList)];
                
                $tanggalPengajuan = now()->subDays(rand(1, 90));
                
                PermohonanSurat::create([
                    // GUNAKAN 'nomor_pemohonan' (sesuai dengan yang ada di kode Anda)
                    'nomor_pemohonan' => 'PS-' . date('Ymd') . '-' . Str::upper(Str::random(6)),
                    'pemohon_warga_id' => $warga->warga_id,
                    'jenis_id' => $jenisSurat->jenis_id,
                    'tanggal_pengajuan' => $tanggalPengajuan,
                    'status' => $status,
                    'catatan' => $status == 'ditolak' ? 'Berkas tidak lengkap' : 
                                ($status == 'selesai' ? 'Berkas sudah diproses' : null),
                    'created_at' => $tanggalPengajuan,
                    'updated_at' => $tanggalPengajuan->copy()->addDays(rand(1, 5)),
                ]);
                
                if ($i % 10 === 0) {
                    echo "   ⏳ Created {$i} permohonan...\n";
                }
            } catch (\Exception $e) {
                echo "   ❌ Error creating permohonan {$i}: " . $e->getMessage() . "\n";
                continue;
            }
        }
        
        $total = PermohonanSurat::count();
        echo "✅ Successfully created {$total} permohonan surat\n";
    }
}