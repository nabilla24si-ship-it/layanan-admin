<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $jenisSuratList = [
            [
                'kode' => 'SKTM',
                'nam_jenis' => 'Surat Keterangan Tidak Mampu',
                'syarat_json' => json_encode(['Fotokopi KTP', 'Fotokopi Kartu Keluarga', 'Surat Pengantar RT'])
            ],
            [
                'kode' => 'SKU',
                'nam_jenis' => 'Surat Keterangan Usaha',
                'syarat_json' => json_encode(['Fotokopi KTP', 'Fotokopi Kartu Keluarga', 'Surat Pengantar RT', 'Foto Tempat Usaha'])
            ],
            [
                'kode' => 'SKM',
                'nam_jenis' => 'Surat Keterangan Meninggal',
                'syarat_json' => json_encode(['Fotokopi KTP Alm', 'Fotokopi Kartu Keluarga', 'Surat Keterangan Dokter'])
            ],
            [
                'kode' => 'SKL',
                'nam_jenis' => 'Surat Keterangan Lahir',
                'syarat_json' => json_encode(['Fotokopi KTP Orang Tua', 'Fotokopi Kartu Keluarga', 'Surat Keterangan Bidan/Dokter'])
            ],
            [
                'kode' => 'SKK',
                'nam_jenis' => 'Surat Keterangan Kerja',
                'syarat_json' => json_encode(['Fotokopi KTP', 'Surat Pengantar RT', 'Fotokopi Izin Usaha'])
            ],
            [
                'kode' => 'SKP',
                'nam_jenis' => 'Surat Keterangan Penghasilan',
                'syarat_json' => json_encode(['Fotokopi KTP', 'Fotokopi Kartu Keluarga', 'Slip Gaji/SPT'])
            ],
            [
                'kode' => 'SKKP',
                'nam_jenis' => 'Surat Keterangan Kependudukan',
                'syarat_json' => json_encode(['Fotokopi KTP', 'Fotokopi Kartu Keluarga', 'Surat Pengantar RT'])
            ],
            [
                'kode' => 'SKB',
                'nam_jenis' => 'Surat Keterangan Belum Menikah',
                'syarat_json' => json_encode(['Fotokopi KTP', 'Fotokopi Kartu Keluarga', 'Surat Pengantar RT'])
            ],
            [
                'kode' => 'SKD',
                'nam_jenis' => 'Surat Keterangan Domisili',
                'syarat_json' => json_encode(['Fotokopi KTP', 'Fotokopi Kartu Keluarga', 'Bukti Sewa/Kontrak'])
            ],
            [
                'kode' => 'SKBM',
                'nam_jenis' => 'Surat Keterangan Belum Memiliki Rumah',
                'syarat_json' => json_encode(['Fotokopi KTP', 'Fotokopi Kartu Keluarga', 'Surat Pengantar RT'])
            ],
        ];

        foreach ($jenisSuratList as $jenis) {
            JenisSurat::create($jenis);
        }

        echo "✅ Created " . JenisSurat::count() . " jenis surat\n";
    }
}