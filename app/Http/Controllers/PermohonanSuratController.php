<?php

namespace App\Http\Controllers;

use App\Models\PermohonanSurat;
use App\Models\JenisSurat;
use App\Models\Warga;
use App\Models\Media;
use App\Models\RiwayatStatusSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PermohonanSuratController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // SEMUA role bisa akses: warga, petugas, superadmin
        // Query berdasarkan role
        $query = PermohonanSurat::with(['pemohon', 'jenisSurat', 'media']);

        if ($user->isWarga()) {
            // Warga hanya bisa lihat milik sendiri
            $warga = Warga::where('user_id', $user->id)->first();

            if (!$warga) {
                $permohonans = new \Illuminate\Pagination\LengthAwarePaginator(
                    [],
                    0,
                    10,
                    1,
                    ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
                );

                $jenisSuratList = JenisSurat::all();
                $statusList = ['pending', 'diproses', 'ditolak', 'selesai'];

                return view('pages.permohonan-surat.index', compact('permohonans', 'jenisSuratList', 'statusList'))
                    ->with('warning', 'Data warga tidak ditemukan. Silahkan lengkapi data warga terlebih dahulu.');
            }

            $query->where('pemohon_warga_id', $warga->warga_id);
        }
        // SuperAdmin dan Petugas bisa lihat semua (tidak perlu filter)

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nomor_pemohonan', 'like', "%{$search}%")
                  ->orWhere('catatan', 'like', "%{$search}%")
                  ->orWhereHas('pemohon', function($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhereHas('jenisSurat', function($q) use ($search) {
                      $q->where('nama_jenis', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%");
                  });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter jenis surat
        if ($request->filled('jenis_surat')) {
            $query->where('jenis_id', $request->input('jenis_surat'));
        }

        // Filter tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_pengajuan', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_pengajuan', '<=', $request->input('tanggal_selesai'));
        }

        $permohonans = $query->latest()
                            ->paginate(12)
                            ->withQueryString();

        $jenisSuratList = JenisSurat::all();
        $statusList = ['pending', 'diproses', 'ditolak', 'selesai'];

        // Hitung statistik
        $stats = PermohonanSurat::getStats();

        return view('pages.permohonan-surat.index', compact('permohonans', 'jenisSuratList', 'statusList', 'stats'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya warga yang bisa membuat permohonan baru
        if (!$user->isWarga()) {
            return redirect()->route('permohonan-surat.index')
                ->with('error', 'Hanya warga yang dapat mengajukan permohonan surat baru.');
        }

        $jenisSurat = JenisSurat::all();

        // Cari data warga berdasarkan user yang login
        $warga = Warga::where('user_id', $user->id)->first();

        if (!$warga) {
            return redirect()->route('permohonan-surat.index')
                ->with('error', 'Data warga tidak ditemukan. Silahkan lengkapi data warga terlebih dahulu.');
        }

        return view('pages.permohonan-surat.create', compact('jenisSurat', 'warga'));
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya warga yang bisa mengajukan permohonan
        if (!$user->isWarga()) {
            return redirect()->route('permohonan-surat.index')
                ->with('error', 'Hanya warga yang dapat mengajukan permohonan surat.');
        }

        $validated = $request->validate([
            'pemohon_warga_id' => 'required|exists:warga,warga_id',
            'jenis_id' => 'required|exists:jenis_surat,jenis_id',
            'catatan' => 'nullable|string|max:500',
            'foto_dokumen.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,webp|max:5120',
        ]);

        // Cek apakah warga yang diajukan adalah milik user yang login
        $warga = Warga::where('warga_id', $validated['pemohon_warga_id'])
                     ->where('user_id', $user->id)
                     ->first();

        if (!$warga) {
            return back()->withErrors(['pemohon_warga_id' => 'Data warga tidak valid.'])->withInput();
        }

        // Generate nomor pemohonan
        $nomorPemohonan = 'PS-' . date('Ymd') . '-' . Str::random(6);

        $permohonan = PermohonanSurat::create([
            'nomor_pemohonan' => $nomorPemohonan,
            'pemohon_warga_id' => $validated['pemohon_warga_id'],
            'jenis_id' => $validated['jenis_id'],
            'tanggal_pengajuan' => now(),
            'status' => 'draft',
            'catatan' => $validated['catatan'],
            'created_by' => $user->id 
        ]);

        // ===== UPLOAD MULTIPLE FILE KE TABEL MEDIA =====
        if ($request->hasFile('foto_dokumen')) {
            foreach ($request->file('foto_dokumen') as $index => $file) {
                if ($file->isValid()) {
                    // 1. Generate nama file unik
                    $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();

                    // 2. Simpan file ke storage
                    $file->storeAs('uploads/permohonan_surat', $fileName, 'public');

                    // 3. Simpan ke tabel media
                    Media::create([
                        'ref_table' => 'permohonan_surat',
                        'ref_id' => $permohonan->permohonan_id,
                        'file_name' => $fileName,
                        'caption' => 'Dokumen Pendukung - ' . ($index + 1),
                        'mime_type' => $file->getMimeType(),
                        'sort_order' => $index
                    ]);
                }
            }
        }

        // Tambah riwayat status awal
         $permohonan->tambahRiwayatStatus('draft', null, 'Permohonan dibuat sebagai draft');

        return redirect()->route('permohonan-surat.index')->with('success', 'Permohonan surat berhasil diajukan.');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();
        $permohonan = PermohonanSurat::with(['pemohon', 'jenisSurat'])->findOrFail($id);

        // Ambil semua file media untuk permohonan ini
        $mediaFiles = Media::where('ref_table', 'permohonan_surat')
                          ->where('ref_id', $id)
                          ->orderBy('sort_order')
                          ->get();

        // Ambil semua berkas persyaratan
        $berkasPersyaratan = $permohonan->berkasPersyaratan()->with('media')->get();

        // Ambil riwayat status
        $riwayatStatus = $permohonan->riwayatStatus()->with('petugas')->get();

        // Cek hak akses
        if ($user->isWarga()) {
            // Warga hanya bisa lihat milik sendiri
            $warga = Warga::where('user_id', $user->id)->first();
            if (!$warga || $permohonan->pemohon_warga_id != $warga->warga_id) {
                return abort(403, 'Anda hanya dapat melihat permohonan sendiri.');
            }
        }
        // SuperAdmin dan Petugas bisa lihat semua

        return view('pages.permohonan-surat.show', compact('permohonan', 'mediaFiles', 'berkasPersyaratan', 'riwayatStatus'));
    }

    public function edit($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya superadmin dan petugas yang bisa edit
        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengedit permohonan surat.');
        }

        $permohonan = PermohonanSurat::findOrFail($id);
        $jenisSurat = JenisSurat::all();
        $warga = Warga::all();

        // Ambil file yang sudah diupload
        $mediaFiles = Media::where('ref_table', 'permohonan_surat')
                          ->where('ref_id', $id)
                          ->orderBy('sort_order')
                          ->get();

        return view('pages.permohonan-surat.edit', compact('permohonan', 'jenisSurat', 'warga', 'mediaFiles'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya superadmin dan petugas yang bisa update
        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengupdate permohonan surat.');
        }

        $permohonan = PermohonanSurat::findOrFail($id);

        $validated = $request->validate([
            'pemohon_warga_id' => 'required|exists:warga,warga_id',
            'jenis_id' => 'required|exists:jenis_surat,jenis_id',
            'status' => 'required|in:pending,diproses,ditolak,selesai',
            'catatan' => 'nullable|string|max:500',
            'foto_dokumen.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,webp|max:5120',
        ]);

        // Simpan status lama untuk riwayat
        $oldStatus = $permohonan->status;
        $newStatus = $validated['status'];

        $permohonan->update([
            'pemohon_warga_id' => $validated['pemohon_warga_id'],
            'jenis_id' => $validated['jenis_id'],
            'status' => $newStatus,
            'catatan' => $validated['catatan']
        ]);

        // ===== UPLOAD FILE BARU =====
        if ($request->hasFile('foto_dokumen')) {
            // Hitung file yang sudah ada
            $existingCount = Media::where('ref_table', 'permohonan_surat')
                                 ->where('ref_id', $id)
                                 ->count();

            foreach ($request->file('foto_dokumen') as $index => $file) {
                if ($file->isValid()) {
                    $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                    $file->storeAs('uploads/permohonan_surat', $fileName, 'public');

                    Media::create([
                        'ref_table' => 'permohonan_surat',
                        'ref_id' => $permohonan->permohonan_id,
                        'file_name' => $fileName,
                        'caption' => 'Dokumen Pendukung - Baru',
                        'mime_type' => $file->getMimeType(),
                        'sort_order' => $existingCount + $index
                    ]);
                }
            }
        }

        // ===== HAPUS FILE YANG DIPILIH =====
        if ($request->has('delete_media')) {
            foreach ($request->delete_media as $mediaId) {
                $media = Media::find($mediaId);
                if ($media) {
                    // Hapus file dari storage
                    Storage::disk('public')->delete('uploads/permohonan_surat/' . $media->file_name);
                    // Hapus dari database
                    $media->delete();
                }
            }
        }

        // Jika status berubah, tambahkan riwayat
        if ($oldStatus !== $newStatus) {
            $keterangan = $request->keterangan_status ?? "Status diubah dari {$oldStatus} menjadi {$newStatus}";
            
            // Dapatkan petugas ID jika ada user petugas yang login
            $petugasId = null;
            if ($user->isSuperAdmin() || $user->isPetugas()) {
                $petugas = Warga::where('user_id', $user->id)->first();
                $petugasId = $petugas->warga_id ?? null;
            }

            $permohonan->tambahRiwayatStatus($newStatus, $petugasId, $keterangan);
        }

        return redirect()->route('permohonan-surat.index')->with('success', 'Permohonan surat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya superadmin yang bisa destroy
        if (!$user->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat menghapus permohonan surat.');
        }

        $permohonan = PermohonanSurat::findOrFail($id);

        // Hapus file media terkait sebelum hapus permohonan
        $mediaFiles = Media::where('ref_table', 'permohonan_surat')
                          ->where('ref_id', $id)
                          ->get();

        foreach ($mediaFiles as $media) {
            Storage::disk('public')->delete('uploads/permohonan_surat/' . $media->file_name);
            $media->delete();
        }

        // Hapus berkas persyaratan terkait
        foreach ($permohonan->berkasPersyaratan as $berkas) {
            $berkasMedia = Media::where('ref_table', 'berkas_persyaratan')
                              ->where('ref_id', $berkas->berkas_id)
                              ->get();
            
            foreach ($berkasMedia as $media) {
                Storage::disk('public')->delete('uploads/berkas_persyaratan/' . $media->file_name);
                $media->delete();
            }
            
            $berkas->delete();
        }

        // Hapus riwayat status
        $permohonan->riwayatStatus()->delete();

        $permohonan->delete();

        return redirect()->route('permohonan-surat.index')->with('success', 'Permohonan surat berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya superadmin dan petugas yang bisa update status
        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengubah status permohonan.');
        }

        $request->validate([
            'status' => 'required|in:draft,diajukan,diproses,ditolak,selesai',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $permohonan = PermohonanSurat::findOrFail($id);
        $oldStatus = $permohonan->status;
        $newStatus = $request->status;

        $permohonan->update(['status' => $newStatus]);

        // Tambah riwayat status
        $petugasId = null;
        if ($user->isSuperAdmin() || $user->isPetugas()) {
            $petugas = Warga::where('user_id', $user->id)->first();
            $petugasId = $petugas->warga_id ?? null;
        }

        $keterangan = $request->keterangan ?? "Status diubah dari {$oldStatus} menjadi {$newStatus}";
        $permohonan->tambahRiwayatStatus($newStatus, $petugasId, $keterangan);

        return redirect()->back()->with('success', 'Status permohonan berhasil diperbarui.');
    }

    public function permohonanSaya()
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya warga yang bisa akses halaman "Permohonan Saya"
        if (!$user->isWarga()) {
            return abort(403, 'Hanya warga yang dapat mengakses halaman ini.');
        }

        $warga = Warga::where('user_id', $user->id)->first();

        if (!$warga) {
            $permohonans = new \Illuminate\Pagination\LengthAwarePaginator(
                [],
                0,
                10,
                1,
                ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
            );

            return view('pages.permohonan_surat.warga_index', compact('permohonans'))
                ->with('warning', 'Data warga tidak ditemukan. Silahkan lengkapi data warga terlebih dahulu.');
        }

        $permohonans = PermohonanSurat::where('pemohon_warga_id', $warga->warga_id)
            ->with(['jenisSurat', 'media'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.permohonan-surat.index', compact('permohonans'));
    }

    public function riwayat($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();
        $permohonan = PermohonanSurat::with(['pemohon', 'jenisSurat'])->findOrFail($id);

        // Cek hak akses
        if ($user->isWarga()) {
            $warga = Warga::where('user_id', $user->id)->first();
            if (!$warga || $permohonan->pemohon_warga_id != $warga->warga_id) {
                return abort(403, 'Anda hanya dapat melihat riwayat permohonan sendiri.');
            }
        }

        $riwayat = RiwayatStatusSurat::with('petugas')
                    ->where('permohonan_id', $id)
                    ->orderBy('waktu', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->get();

        return view('pages.riwayat-status.index', compact('permohonan', 'riwayat'));
    }
}