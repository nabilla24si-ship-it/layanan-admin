<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermohonanSurat extends Model
{
    use HasFactory;

    protected $table = 'permohonan_surat';
    protected $primaryKey = 'permohonan_id';

    protected $fillable = [
        'nomor_pemohonan',  
        'pemohon_warga_id',
        'jenis_id',
        'tanggal_pengajuan',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
    ];

    protected $appends = [
        'file_count',
        'media_preview'
    ];

    // PERBAIKAN: Tambah property untuk status ENUM
    public const STATUS_DRAFT = 'draf';      // ❗ PERHATIAN: 'draf' bukan 'draft'
    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_SELESAI = 'selesai';

    public function berkasPersyaratan()
    {
        return $this->hasMany(BerkasPersyaratan::class, 'permohonan_id', 'permohonan_id');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatusSurat::class, 'permohonan_id', 'permohonan_id')
                    ->orderBy('waktu', 'desc');
    }

    public function media()
    {
        return $this->hasMany(Media::class, 'ref_id', 'permohonan_id')
                    ->where('ref_table', 'permohonan_surat')
                    ->orderBy('sort_order');
    }

    public function tambahRiwayatStatus($status, $petugasId, $keterangan = null)
    {
        return $this->riwayatStatus()->create([
            'status' => $status,
            'petugas_warga_id' => $petugasId,
            'waktu' => now(),
            'keterangan' => $keterangan
        ]);
    }

    public function getStatusTerakhirAttribute()
    {
        return $this->riwayatStatus->first();
    }

    public function pemohon()
    {
        return $this->belongsTo(Warga::class, 'pemohon_warga_id', 'warga_id');
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_id', 'jenis_id');
    }

    public function getFileCountAttribute()
    {
        return $this->media()->count();
    }

    public function getMediaPreviewAttribute()
    {
        $media = $this->media()->first();
        if ($media && str_contains($media->mime_type, 'image')) {
            return asset('storage/' . $media->file_url);
        }
        return null;
    }

    public function scopeSearch($query, $request, array $columns)
    {
        if ($request->filled('search')) {
            $query->where(function($q) use ($request, $columns) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'LIKE', '%' . $request->search . '%');
                }
            })
            ->orWhereHas('pemohon', function($q) use ($request) {
                $q->where('nama', 'LIKE', '%' . $request->search . '%');
            })
            ->orWhereHas('jenisSurat', function($q) use ($request) {
                $q->where('nama_jenis', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('kode', 'LIKE', '%' . $request->search . '%');
            });
        }
        return $query;
    }

    // PERBAIKAN: Update status label untuk 'draf' (bukan 'draft')
    public function getStatusLabelAttribute()
    {
        $labels = [
            'draf' => ['text' => 'Draft', 'class' => 'secondary'],      // ❗ 'draf' bukan 'draft'
            'diajukan' => ['text' => 'Diajukan', 'class' => 'info'],
            'diproses' => ['text' => 'Diproses', 'class' => 'primary'],
            'ditolak' => ['text' => 'Ditolak', 'class' => 'danger'],
            'selesai' => ['text' => 'Selesai', 'class' => 'success']
        ];

        return $labels[$this->status] ?? ['text' => 'Unknown', 'class' => 'secondary'];
    }

    // PERBAIKAN: Update getStats untuk 'draf'
    public static function getStats()
    {
        $total = self::count();
        $draf = self::where('status', 'draf')->count();     // ❗ 'draf' bukan 'draft'
        $diajukan = self::where('status', 'diajukan')->count();
        $diproses = self::where('status', 'diproses')->count();
        $ditolak = self::where('status', 'ditolak')->count();
        $selesai = self::where('status', 'selesai')->count();

        return [
            'total' => $total,
            'draf' => $draf,          // ❗ 'draf' bukan 'draft'
            'diajukan' => $diajukan,
            'diproses' => $diproses,
            'ditolak' => $ditolak,
            'selesai' => $selesai,
        ];
    }

    // PERBAIKAN: Update status text untuk 'draf'
    public function getStatusTextAttribute()
    {
        $statuses = [
            'draf' => 'Draft',          // ❗ 'draf' bukan 'draft'
            'diajukan' => 'Diajukan',
            'diproses' => 'Diproses',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai'
        ];

        return $statuses[$this->status] ?? 'Tidak diketahui';
    }

    // PERBAIKAN: Update status color untuk 'draf'
    public function getStatusColorAttribute()
    {
        $colors = [
            'draf' => 'secondary',      // ❗ 'draf' bukan 'draft'
            'diajukan' => 'info',
            'diproses' => 'primary',
            'ditolak' => 'danger',
            'selesai' => 'success'
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    public function scopeByStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    public function scopeByJenisSurat($query, $jenisId)
    {
        if ($jenisId) {
            return $query->where('jenis_id', $jenisId);
        }
        return $query;
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        if ($startDate && $endDate) {
            return $query->whereBetween('tanggal_pengajuan', [$startDate, $endDate]);
        } elseif ($startDate) {
            return $query->where('tanggal_pengajuan', '>=', $startDate);
        } elseif ($endDate) {
            return $query->where('tanggal_pengajuan', '<=', $endDate);
        }
        return $query;
    }

    public function scopeByWarga($query, $wargaId)
    {
        if ($wargaId) {
            return $query->where('pemohon_warga_id', $wargaId);
        }
        return $query;
    }
}