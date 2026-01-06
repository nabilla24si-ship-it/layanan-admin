<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Warga;
use App\Models\PermohonanSurat;
use App\Models\JenisSurat;

class DashboardController extends Controller
{
    public function index()
    {
        // Pastikan user terautentikasi
        $user = Auth::user();
        
        if (!$user) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $data = [];

        if ($user->isSuperAdmin() || $user->isPetugas()) {
            // Data untuk Admin/Petugas
            $data['totalPermohonan'] = PermohonanSurat::count();
            $data['permohonanPending'] = PermohonanSurat::where('status', 'diajukan')->count(); // Ganti 'pending' dengan 'diajukan'
            $data['permohonanSelesai'] = PermohonanSurat::where('status', 'selesai')->count();
            $data['totalWarga'] = Warga::count();

            $data['role'] = $user->isSuperAdmin() ? 'superadmin' : 'petugas';

        } elseif ($user->isWarga()) {
            // Cari warga berdasarkan user_id
            $warga = Warga::where('user_id', $user->id)->first();

            // Jika belum ada data warga untuk user ini
            if (!$warga) {
                $warga = Warga::create([
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'no_ktp' => '0000000000000000',
                    'jenis_kelamin' => 'L',
                    'agama' => 'Islam',
                    'pekerjaan' => 'Wiraswasta',
                    'telp' => '-',
                ]);
            }

            // Query dengan warga_id yang benar
            $data['permohonanSaya'] = PermohonanSurat::where('pemohon_warga_id', $warga->warga_id)->count();
            $data['permohonanDiterima'] = PermohonanSurat::where('pemohon_warga_id', $warga->warga_id)
                ->where('status', 'selesai')->count();
            $data['permohonanPending'] = PermohonanSurat::where('pemohon_warga_id', $warga->warga_id)
                ->where('status', 'diajukan')->count(); // Ganti 'pending' dengan 'diajukan'

            $data['role'] = 'warga';
            $data['warga'] = $warga;
        } else {
            // Jika role tidak dikenali, redirect ke login
            Auth::logout();
            return redirect('/login')->with('error', 'Role tidak valid.');
        }

        return view('dashboard', $data);
    }
}