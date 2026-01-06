<?php

namespace Database\Seeders;

use App\Models\RiwayatStatusSurat;
use App\Models\PermohonanSurat;
use App\Models\Warga;
use Illuminate\Database\Seeder;

class RiwayatStatusSuratSeeder extends Seeder
{
    public function run(): void
    {
        echo "🔍 Checking dependencies for RiwayatStatusSuratSeeder...\n";
        
        // Cek apakah ada data permohonan
        $permohonanCount = PermohonanSurat::count();
        $wargaCount = Warga::count();
        
        if ($permohonanCount === 0) {
            echo "❌ Seeder RiwayatStatusSurat membutuhkan data PermohonanSurat!\n";
            echo "   Jalankan: php artisan db:seed --class=PermohonanSuratSeeder\n";
            return;
        }
        
        if ($wargaCount === 0) {
            echo "❌ Seeder RiwayatStatusSurat membutuhkan data Warga!\n";
            echo "   Jalankan: php artisan db:seed --class=WargaSeeder\n";
            return;
        }
        
        echo "✅ Found {$permohonanCount} permohonan and {$wargaCount} warga\n";
        echo "🔄 Creating riwayat status...\n";
        
        $permohonanList = PermohonanSurat::all();
        $wargaList = Warga::all(); // Ambil semua warga sebagai potensi petugas
        
        $riwayatCount = 0;

        foreach ($permohonanList as $permohonan) {
            $statusFlow = $this->generateStatusFlow($permohonan->status);
            
            foreach ($statusFlow as $index => $statusData) {
                // Ambil warga random sebagai petugas
                $petugas = $wargaList->random();
                
                RiwayatStatusSurat::create([
                    'permohonan_id' => $permohonan->permohonan_id,
                    'status' => $statusData['status'],
                    'petugas_warga_id' => $petugas->warga_id,
                    'waktu' => $permohonan->created_at->addHours($index * 2),
                    'keterangan' => $this->getKeteranganStatus($statusData['status']),
                    'created_at' => $permohonan->created_at->addHours($index * 2),
                ]);
                
                $riwayatCount++;
            }
            
            // Progress indicator
            if ($riwayatCount % 50 === 0) {
                echo "   ⏳ Created {$riwayatCount} riwayat...\n";
            }
        }

        echo "✅ Created {$riwayatCount} riwayat status\n";
    }

    private function generateStatusFlow($finalStatus)
    {
        $allStatuses = ['draft', 'diajukan', 'diproses', 'selesai', 'ditolak'];
        $finalIndex = array_search($finalStatus, $allStatuses);
        
        // Jika status tidak ditemukan, beri default flow
        if ($finalIndex === false) {
            return [['status' => $finalStatus]];
        }
        
        $flow = [];
        for ($i = 0; $i <= $finalIndex; $i++) {
            $flow[] = ['status' => $allStatuses[$i]];
        }
        
        return $flow;
    }

    private function getKeteranganStatus($status)
    {
        $keterangan = [
            'draft' => 'Permohonan dibuat sebagai draft',
            'diajukan' => 'Permohonan telah diajukan oleh pemohon',
            'diproses' => 'Permohonan sedang diproses oleh petugas',
            'selesai' => 'Permohonan telah selesai diproses',
            'ditolak' => 'Permohonan ditolak karena berkas tidak lengkap'
        ];
        
        return $keterangan[$status] ?? 'Status tidak diketahui';
    }
}