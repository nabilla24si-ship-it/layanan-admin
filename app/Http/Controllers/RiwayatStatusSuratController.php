<?php

namespace App\Http\Controllers;

use App\Models\RiwayatStatusSurat;
use App\Models\PermohonanSurat;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatStatusSuratController extends Controller
{
    /**
     * Menampilkan riwayat untuk permohonan tertentu
     */
  // Di RiwayatStatusSuratController.php - method index()
public function index($permohonanId)
{
    if (!auth()->check()) {
        return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
    }

    // Validasi dan cari permohonan
    $permohonan = PermohonanSurat::with(['pemohon', 'jenisSurat'])->find($permohonanId);
    
    if (!$permohonan) {
        return back()->withErrors('Permohonan tidak ditemukan.');
    }

    $riwayat = RiwayatStatusSurat::with('petugas')
                ->where('permohonan_id', $permohonanId)
                ->orderBy('waktu', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();

    return view('pages.riwayat-status.index', compact('permohonan', 'riwayat'));
}

    /**
     * Menampilkan SEMUA riwayat (admin/petugas only)
     */
    public function listAll()
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = auth()->user();

        // Hanya admin/petugas yang bisa melihat semua riwayat
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat melihat semua riwayat.');
        }

        $riwayat = RiwayatStatusSurat::with(['permohonan', 'petugas'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Return view yang berbeda atau gunakan view yang sama dengan parameter
        return view('pages.riwayat-status.index', [
            'riwayat' => $riwayat,
            'isAllView' => true, // Flag untuk membedakan tampilan
            'permohonan' => null // Karena bukan untuk permohonan tertentu
        ]);
    }

    /**
     * Menampilkan form tambah riwayat
     */
    public function create($permohonanId)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa tambah riwayat
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat menambah riwayat status.');
        }

        $permohonan = PermohonanSurat::findOrFail($permohonanId);

        return view('pages.riwayat-status.create', compact('permohonan'));
    }

    /**
     * Menyimpan riwayat baru
     */
    public function store(Request $request, $permohonanId)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa tambah riwayat
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat menambah riwayat status.');
        }

        $request->validate([
            'status' => 'required|in:draf,diajukan,diproses,selesai,ditolak',
            'waktu' => 'required|date',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // Dapatkan petugas_warga_id dari user yang login
        $warga = Warga::where('user_id', $user->id)->first();
        
        if (!$warga) {
            return back()->withErrors(['general' => 'Data warga tidak ditemukan.'])->withInput();
        }

        // Update status permohonan
        $permohonan = PermohonanSurat::findOrFail($permohonanId);
        $permohonan->update(['status' => $request->status]);

        // Buat riwayat
        RiwayatStatusSurat::create([
            'permohonan_id' => $permohonanId,
            'status' => $request->status,
            'petugas_warga_id' => $warga->warga_id,
            'waktu' => $request->waktu,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('riwayat-status.index', $permohonanId)
                         ->with('success', 'Riwayat status berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit riwayat
     */

 public function edit($id)
{
    if (!auth()->check()) {
        return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
    }

    $user = Auth::user();

    // Hanya admin/petugas yang bisa edit
    if (!$user->isSuperAdmin() && !$user->isPetugas()) {
        return abort(403, 'Hanya Admin/Petugas yang dapat mengedit riwayat status.');
    }

    $riwayat = RiwayatStatusSurat::with(['permohonan', 'petugas'])->findOrFail($id);
    $permohonan = $riwayat->permohonan;

    // SOLUSI: Ambil SEMUA warga (karena semua petugas adalah warga)
    $petugasList = $user->isSuperAdmin() 
        ? Warga::orderBy('nama')->get() 
        : collect();

    return view('pages.riwayat-status.edit', compact('riwayat', 'permohonan', 'petugasList'));
}

    /**
     * Update riwayat
     */
    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa update
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat mengupdate riwayat status.');
        }

        $riwayat = RiwayatStatusSurat::findOrFail($id);

        $request->validate([
            'status' => 'required|in:draf,diajukan,diproses,selesai,ditolak',
            'waktu' => 'required|date',
            'keterangan' => 'nullable|string|max:500',
            'petugas_warga_id' => 'nullable|exists:warga,warga_id'
        ]);

        // Jika super admin, boleh ganti petugas. Jika bukan, tetap petugas asli
        $petugasId = ($user->isSuperAdmin() && $request->filled('petugas_warga_id'))
            ? $request->petugas_warga_id
            : $riwayat->petugas_warga_id;

        // Update permohonan jika status berubah
        if ($riwayat->status != $request->status) {
            $riwayat->permohonan->update(['status' => $request->status]);
        }

        $riwayat->update([
            'status' => $request->status,
            'waktu' => $request->waktu,
            'keterangan' => $request->keterangan,
            'petugas_warga_id' => $petugasId
        ]);

        return redirect()->route('riwayat-status.index', $riwayat->permohonan_id)
                         ->with('success', 'Riwayat status berhasil diperbarui.');
    }

    /**
     * Menampilkan detail riwayat
     */
    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();
        $riwayat = RiwayatStatusSurat::with(['permohonan', 'petugas'])->findOrFail($id);
        $permohonan = $riwayat->permohonan;

        // Cek hak akses
        if ($user->isWarga()) {
            $warga = Warga::where('user_id', $user->id)->first();
            if (!$warga || $permohonan->pemohon_warga_id != $warga->warga_id) {
                return abort(403, 'Anda hanya dapat melihat riwayat permohonan sendiri.');
            }
        }

        return view('pages.riwayat-status.show', compact('riwayat', 'permohonan'));
    }

    /**
     * Hapus riwayat
     */
    public function destroy($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya super admin yang bisa hapus
        if (!$user->isSuperAdmin()) {
            return abort(403, 'Hanya Super Admin yang dapat menghapus riwayat status.');
        }

        $riwayat = RiwayatStatusSurat::findOrFail($id);
        $permohonanId = $riwayat->permohonan_id;
        $riwayat->delete();

        return redirect()->route('riwayat-status.index', $permohonanId)
                         ->with('success', 'Riwayat status berhasil dihapus.');
    }
}