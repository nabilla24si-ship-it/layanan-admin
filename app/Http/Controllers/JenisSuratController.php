<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JenisSuratController extends Controller
{
  public function index(Request $request)
{
    if (!auth()->check()) {
        return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
    }

    $user = Auth::user();

    // Warga tidak bisa akses halaman ini
    if ($user->isWarga()) {
        return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengakses halaman ini.');
    }

    // Query dasar
    $query = JenisSurat::query(); 

    // Search functionality
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('kode', 'like', "%{$search}%")
              ->orWhere('nam_jenis', 'like', "%{$search}%"); // Ganti menjadi nam_jenis
        });
    }

    // Filter by kode
    if ($request->filled('kode')) {
        $query->where('kode', $request->kode);
    }

    // Filter by syarat
    if ($request->filled('syarat')) {
        if ($request->syarat === 'with') {
            $query->whereNotNull('syarat_json')->where('syarat_json', '!=', '');
        } elseif ($request->syarat === 'without') {
            $query->whereNull('syarat_json')->orWhere('syarat_json', '');
        }
    }

    $surats = $query->orderBy('created_at', 'desc')
                   ->paginate(9)
                   ->withQueryString();

    // Hitung statistik
    $stats = [
        'total' => JenisSurat::count(),
        'with_syarat' => JenisSurat::whereNotNull('syarat_json')->where('syarat_json', '!=', '')->count(),
        'total_permohonan' => \App\Models\PermohonanSurat::count(),
    ];

    return view('pages.jenis-surat.index', compact('surats', 'stats'));
}
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya superadmin yang bisa create
        if (!$user->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat menambah jenis surat.');
        }

        return view('pages.jenis-surat.create');
    }
 public function store(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat menambah jenis surat.');
        }

        $validated = $request->validate([
            'kode' => 'required|unique:jenis_surat,kode|string|max:20',
            'nama_jenis' => 'required|string|max:100',
            'syarat_json' => 'nullable|string',
            'foto_template.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,webp|max:5120',
        ]);

        // Mapping dari 'nama_jenis' (form) ke 'nam_jenis' (database)
        $validated['nam_jenis'] = $validated['nama_jenis'];
        unset($validated['nama_jenis']);

        // Process syarat_json
        if (!empty($validated['syarat_json'])) {
            $syarat_array = array_map('trim', explode(',', $validated['syarat_json']));
            $validated['syarat_json'] = json_encode($syarat_array);
        }

        // Create jenis surat
        $jenisSurat = JenisSurat::create($validated);

        // ===== UPLOAD MULTIPLE FILE TEMPLATE =====
        if ($request->hasFile('foto_template')) {
            foreach ($request->file('foto_template') as $index => $file) {
                if ($file->isValid()) {
                    // 1. Generate nama file unik
                    $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();

                    // 2. Simpan file ke storage
                    $file->storeAs('uploads/jenis_surat', $fileName, 'public');

                    // 3. Simpan ke tabel media - PASTIKAN MENGGUNAKAN 'file_url' bukan 'file_name'
                    Media::create([
                        'ref_table' => 'jenis_surat',
                        'ref_id' => $jenisSurat->jenis_id,
                        'file_url' => 'uploads/jenis_surat/' . $fileName, // Kolom yang ada di tabel
                        'caption' => 'Template ' . $jenisSurat->nam_jenis . ' - ' . ($index + 1),
                        'mime_type' => $file->getMimeType(),
                        'sort_order' => $index
                    ]);
                }
            }
        }

        return redirect()->route('jenis-surat.index')->with('success', 'Jenis surat berhasil ditambahkan.');
    }
    public function edit($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Warga tidak bisa edit
        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengedit jenis surat.');
        }

        $surat = JenisSurat::with(['media', 'permohonans'])->findOrFail($id);
        
        // Ambil file media untuk jenis surat ini
        $mediaFiles = Media::where('ref_table', 'jenis_surat')
                          ->where('ref_id', $id)
                          ->orderBy('sort_order')
                          ->get();

        return view('pages.jenis-surat.edit', compact('surat', 'mediaFiles'));
    }

  public function update(Request $request, $id)
{
    if (!auth()->check()) {
        return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
    }

    $user = Auth::user();

    // Warga tidak bisa update
    if ($user->isWarga()) {
        return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengupdate jenis surat.');
    }

    $surat = JenisSurat::findOrFail($id);

    $validated = $request->validate([
        'kode' => 'required|unique:jenis_surat,kode,' . $id . ',jenis_id|string|max:20',
        'nama_jenis' => 'required|string|max:100',
        'syarat_json' => 'nullable|string',
        'foto_template.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,webp|max:5120',
    ]);

    // Mapping dari 'nama_jenis' (form) ke 'nam_jenis' (database)
    $validated['nam_jenis'] = $validated['nama_jenis'];
    unset($validated['nama_jenis']);

    // Process syarat_json
    if (!empty($validated['syarat_json'])) {
        $syarat_array = array_map('trim', explode(',', $validated['syarat_json']));
        $validated['syarat_json'] = json_encode($syarat_array);
    } else {
        $validated['syarat_json'] = null;
    }

    // Update jenis surat
    $surat->update($validated);

    // ===== UPLOAD FILE BARU =====
    if ($request->hasFile('foto_template')) {
        // Hitung file yang sudah ada
        $existingCount = Media::where('ref_table', 'jenis_surat')
                             ->where('ref_id', $id)
                             ->count();

        foreach ($request->file('foto_template') as $index => $file) {
            if ($file->isValid()) {
                $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $file->storeAs('uploads/jenis_surat', $fileName, 'public');

                // PERBAIKAN: Tambahkan 'file_url' yang wajib
                Media::create([
                    'ref_table' => 'jenis_surat',
                    'ref_id' => $surat->jenis_id,
                    'file_url' => 'uploads/jenis_surat/' . $fileName, // INI YANG DITAMBAHKAN
                    'caption' => 'Template ' . $surat->nam_jenis . ' - Baru',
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
                Storage::disk('public')->delete($media->file_url);
                // Hapus dari database
                $media->delete();
            }
        }
    }

    return redirect()->route('jenis-surat.index')->with('success', 'Jenis surat berhasil diperbarui.');
}
public function destroy($id)
{
    if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
        return abort(403, 'Hanya Super Administrator yang dapat menghapus jenis surat.');
    }

    $surat = JenisSurat::findOrFail($id);

    // PERBAIKAN: Hapus data terkait secara berurutan (dari child ke parent)
    
    // 1. Dapatkan semua permohonan surat terkait jenis ini
    $permohonanIds = \App\Models\PermohonanSurat::where('jenis_id', $id)
        ->pluck('permohonan_id')
        ->toArray();

    if (!empty($permohonanIds)) {
        // 1a. Hapus riwayat status untuk setiap permohonan
        \App\Models\RiwayatStatusSurat::whereIn('permohonan_id', $permohonanIds)->delete();
        
        // 1b. Hapus berkas persyaratan untuk setiap permohonan
        \App\Models\BerkasPersyaratan::whereIn('permohonan_id', $permohonanIds)->delete();
        
        // 1c. Hapus media untuk permohonan
        \App\Models\Media::where('ref_table', 'permohonan_surat')
            ->whereIn('ref_id', $permohonanIds)
            ->delete();
            
        // 1d. Sekarang hapus permohonan surat itu sendiri
        \App\Models\PermohonanSurat::where('jenis_id', $id)->delete();
    }

    // 2. Hapus semua media untuk jenis surat ini
    $mediaFiles = Media::where('ref_table', 'jenis_surat')
                      ->where('ref_id', $id)
                      ->get();

    foreach ($mediaFiles as $media) {
        Storage::disk('public')->delete($media->file_url);
        $media->delete();
    }

    // 3. Sekarang baru hapus jenis surat
    $surat->delete();

    return redirect()->route('jenis-surat.index')->with('success', 'Jenis surat berhasil dihapus.');
}
  public function show($id)
{
    if (!auth()->check()) {
        return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
    }

    $user = Auth::user();

    // Warga tidak bisa akses halaman detail
    if ($user->isWarga()) {
        return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengakses halaman ini.');
    }

    $surat = JenisSurat::with(['media', 'permohonans' => function($query) {
        $query->with('pemohon')->orderBy('created_at', 'desc')->limit(10);
    }])->findOrFail($id);

    $mediaFiles = Media::where('ref_table', 'jenis_surat')
                      ->where('ref_id', $id)
                      ->orderBy('sort_order')
                      ->get();

    // PERBAIKAN: Dapatkan syarat_list dari model, jangan null
    $syarat_list = $surat->syarat_list; // Ini akan menggunakan accessor dari model

    return view('pages.jenis-surat.show', compact('surat', 'mediaFiles', 'syarat_list'));
}

    public function downloadTemplate($id, $mediaId = null)
    {
        if (!auth()->check()) {
            return abort(403, 'Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mendownload template.');
        }

        if ($mediaId) {
            // Download specific media file
            $media = Media::where('ref_table', 'jenis_surat')
                         ->where('ref_id', $id)
                         ->where('media_id', $mediaId)
                         ->firstOrFail();

            $filePath = storage_path('app/public/uploads/jenis_surat/' . $media->file_name);
            
            if (!file_exists($filePath)) {
                return back()->with('error', 'File template tidak ditemukan.');
            }

            return response()->download($filePath, $media->file_name);
        } else {
            // Download all media files as zip (optional)
            return back()->with('error', 'Fitur download semua file dalam format ZIP belum tersedia.');
        }
    }
}