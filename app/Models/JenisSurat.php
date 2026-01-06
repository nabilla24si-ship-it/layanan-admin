<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    use HasFactory;

    protected $table = 'jenis_surat';
    protected $primaryKey = 'jenis_id';
    
    protected $fillable = ['kode', 'nam_jenis', 'syarat_json'];

    // PERBAIKAN: Foreign key adalah 'jenis_id' bukan 'jenis_surat_id'
    public function permohonans()
    {
        return $this->hasMany(PermohonanSurat::class, 'jenis_id', 'jenis_id');
    }

    public function permohonanSurats()
    {
        return $this->hasMany(PermohonanSurat::class, 'jenis_id', 'jenis_id');
    }

    public function media()
    {
        return $this->hasMany(Media::class, 'ref_id', 'jenis_id')
                    ->where('ref_table', 'jenis_surat')
                    ->orderBy('sort_order');
    }

    // Accessor untuk syarat_json
    public function getSyaratListAttribute()
    {
        if ($this->syarat_json) {
            $syarat = json_decode($this->syarat_json, true);
            return is_array($syarat) ? $syarat : [];
        }
        return [];
    }

    // Accessor untuk nam_jenis (agar bisa menggunakan $surat->nama_jenis)
    public function getNamaJenisAttribute()
    {
        return $this->nam_jenis;
    }
}