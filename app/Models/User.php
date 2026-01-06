<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // superadmin, petugas, warga
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'foto_profil',
        'role_label',
        'initials', // HAPUS 'status_label' karena tidak ada is_active
    ];

    // Relasi dengan warga
    public function warga()
    {
        return $this->hasOne(Warga::class, 'user_id', 'id');
    }

    // Relasi dengan media (foto profil)
    public function media()
    {
        return $this->hasOne(Media::class, 'ref_id', 'id')
                    ->where('ref_table', 'users');
    }

    // Accessor untuk foto profil
  public function getFotoProfilAttribute()
{
    $media = $this->media;
    
    if ($media && $media->file_name) {
        $filePath = 'users/foto_profil/' . $media->file_name;
        
        // PERBAIKI: Cek file benar-benar ada
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($filePath)) {
            return asset('storage/' . $filePath);  // ✅ Kembalikan URL lengkap
        }
    }
    
    // Return default avatar
    return $this->getDefaultAvatar();
}

    // Accessor untuk role label
    public function getRoleLabelAttribute()
    {
        $labels = [
            'superadmin' => ['text' => 'Super Admin', 'class' => 'danger'],
            'petugas' => ['text' => 'Petugas', 'class' => 'warning'],
            'warga' => ['text' => 'Warga', 'class' => 'success'],
        ];
        
        return $labels[$this->role] ?? ['text' => 'Unknown', 'class' => 'secondary'];
    }

    // HAPUS method getStatusLabelAttribute karena tidak ada is_active
    // atau ubah menjadi selalu aktif:
    public function getStatusLabelAttribute()
    {
        return ['text' => 'Aktif', 'class' => 'success']; // Selalu aktif karena tidak ada status
    }

    // Accessor untuk initials
    public function getInitialsAttribute()
    {
        $words = explode(' ', $this->name);
        $initials = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
                if (strlen($initials) >= 2) break;
            }
        }
        
        return $initials ?: strtoupper($this->name[0] ?? 'U');
    }

    // Method untuk mendapatkan avatar default
    public function getDefaultAvatar()
    {
        // Menggunakan DiceBear API untuk avatar default
        $colors = ['FFAD08', 'FFD166', 'EF476F', '06D6A0', '118AB2', '073B4C'];
        $color = $colors[array_rand($colors)];
        
        return 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($this->email) . '&backgroundColor=' . $color;
    }

    // Cek role
    public function isSuperAdmin()
    {
        return $this->role === 'superadmin';
    }

    public function isPetugas()
    {
        return $this->role === 'petugas';
    }

    public function isWarga()
    {
        return $this->role === 'warga';
    }

    // Scope untuk search
    public function scopeSearch(Builder $query, $request, array $columns = []): Builder
    {
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search, $columns) {
                if (!empty($columns)) {
                    foreach ($columns as $column) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                } else {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                }
            });
        }

        return $query;
    }

    // Scope untuk filter by role
    public function scopeFilterByRole(Builder $query, ?string $role): Builder
    {
        if ($role) {
            return $query->where('role', $role);
        }

        return $query;
    }

    // HAPUS atau KOMENTARI scope FilterByStatus karena tidak ada is_active
    /*
    public function scopeFilterByStatus(Builder $query, ?string $status): Builder
    {
        if ($status === 'active') {
            return $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            return $query->where('is_active', false);
        }

        return $query;
    }
    */

    // Scope untuk sort
    public function scopeSort(Builder $query, ?string $sort = 'newest'): Builder
    {
        switch ($sort) {
            case 'oldest':
                return $query->orderBy('created_at', 'asc');
            case 'name_asc':
                return $query->orderBy('name', 'asc');
            case 'name_desc':
                return $query->orderBy('name', 'desc');
            case 'newest':
            default:
                return $query->orderBy('created_at', 'desc');
        }
    }

    // Method untuk statistik - PERBAIKI
    public static function getStats()
    {
        $total = self::count();
        $superadmin = self::where('role', 'superadmin')->count();
        $petugas = self::where('role', 'petugas')->count();
        $warga = self::where('role', 'warga')->count();
        
        // HAPUS bagian active/inactive karena tidak ada is_active
        return [
            'total' => $total,
            'superadmin' => $superadmin,
            'petugas' => $petugas,
            'warga' => $warga,
            // HAPUS 'active' dan 'inactive'
        ];
    }

    // Method untuk format tanggal bergabung
    public function getJoinedAtAttribute()
    {
        return $this->created_at->format('d M Y');
    }

    // Method untuk format tanggal bergabung dengan waktu
    public function getJoinedAtFullAttribute()
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    // Method untuk cek apakah email sudah diverifikasi
    public function getIsVerifiedAttribute()
    {
        return !is_null($this->email_verified_at);
    }
}