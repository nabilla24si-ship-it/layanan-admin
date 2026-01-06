<?php

namespace App\Http\Controllers;

use App\Models\BerkasPersyaratan;
use App\Models\PermohonanSurat;
use App\Models\Warga;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BerkasPersyaratanController extends Controller
{
    /**
     * Menampilkan berkas persyaratan
     * Jika ada $permohonanId: tampilkan berkas untuk permohonan tertentu
     * Jika tidak ada: tampilkan semua berkas (admin/petugas)
     */
    public function index(Request $request, $permohonanId = null)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        // Jika ada permohonanId, tampilkan berkas untuk permohonan tertentu
        if ($permohonanId) {
            $permohonan = PermohonanSurat::with('pemohon', 'jenisSurat')->findOrFail($permohonanId);
            $berkas = BerkasPersyaratan::with('media')->where('permohonan_id', $permohonanId)->get();

            return view('pages.berkas-persyaratan.index', compact('permohonan', 'berkas'));
        }
        
        // Jika tidak ada permohonanId, tampilkan semua berkas (hanya untuk admin/petugas)
        $user = Auth::user();
        
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengakses semua berkas.');
        }

        $query = BerkasPersyaratan::with(['permohonan.jenisSurat', 'permohonan.pemohon', 'media']);

        // Filter berdasarkan validitas
        if ($request->filled('valid')) {
            $query->where('valid', $request->valid);
        }

        // Filter berdasarkan permohonan
        if ($request->filled('permohonan_id')) {
            $query->where('permohonan_id', $request->permohonan_id);
        }

        $berkas = $query->orderBy('created_at', 'desc')
                       ->paginate(15)
                       ->withQueryString();

        $permohonanList = PermohonanSurat::with('pemohon')->get();

        // Hitung statistik
        $stats = [
            'total' => BerkasPersyaratan::count(),
            'valid' => BerkasPersyaratan::where('valid', true)->count(),
            'pending' => BerkasPersyaratan::where('valid', false)->count(),
        ];

        // Parameter untuk membedakan tampilan
        $isAllView = true;
        
        return view('pages.berkas-persyaratan.index', compact('berkas', 'permohonanList', 'stats', 'isAllView'));
    }

    /**
     * Menampilkan form upload berkas
     */
    public function create($permohonanId)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa upload
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengupload berkas.');
        }

        $permohonan = PermohonanSurat::findOrFail($permohonanId);

        return view('pages.berkas-persyaratan.create', compact('permohonan'));
    }

    /**
     * Menyimpan berkas baru dengan sistem upload multiple
     */
    public function store(Request $request, $permohonanId)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa upload
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat mengupload berkas.');
        }

        $request->validate([
            'nama_berkas' => 'required|string|max:255',
            'foto_berita_acara.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,webp|max:5120',
        ]);

        try {
            // Buat record berkas dulu
            $berkas = BerkasPersyaratan::create([
                'permohonan_id' => $permohonanId,
                'nama_berkas' => $request->nama_berkas,
                'valid' => false,
            ]);

            // ===== UPLOAD MULTIPLE FILE KE TABEL MEDIA =====
            if ($request->hasFile('foto_berita_acara')) {
                foreach ($request->file('foto_berita_acara') as $index => $file) {
                    if ($file->isValid()) {
                        // 1. Generate nama file unik
                        $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();

                        // 2. Simpan file ke storage
                        $file->storeAs('uploads/berkas_persyaratan', $fileName, 'public');

                        // 3. Simpan ke tabel media
                       Media::create([
    'ref_table' => 'berkas_persyaratan',
    'ref_id' => $berkas->berkas_id,
    'file_name' => $fileName,
    'file_url' => 'uploads/berkas_persyaratan/' . $fileName, // Add this line
    'caption' => $request->nama_berkas . ' - ' . ($index + 1),
    'mime_type' => $file->getMimeType(),
    'sort_order' => $index
]);
                    }
                }
            }

            return redirect()->route('berkas-persyaratan.index', $permohonanId)
                            ->with('success', 'Berkas berhasil diupload.');
        } catch (\Exception $e) {
            \Log::error('Upload error: ' . $e->getMessage());
            return back()->withErrors(['foto_berita_acara' => 'Gagal mengupload berkas: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Menampilkan detail berkas
     */
public function show($id)
{
    if (!auth()->check()) {
        return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
    }

    $user = Auth::user();
    $berkas = BerkasPersyaratan::with(['permohonan.pemohon', 'permohonan.jenisSurat'])->findOrFail($id);

    // Ambil semua file media untuk berkas ini
    $mediaFiles = Media::where('ref_table', 'berkas_persyaratan')
                      ->where('ref_id', $id)
                      ->orderBy('sort_order')
                      ->get()
                      ->map(function ($file) {
                          // Tambahkan URL yang benar
                          $file->url = asset('storage/uploads/berkas_persyaratan/' . $file->file_name);
                          $file->storage_path = storage_path('app/public/uploads/berkas_persyaratan/' . $file->file_name);
                          $file->exists = file_exists($file->storage_path);
                          return $file;
                      });

    // Cek hak akses
    if ($user->isWarga()) {
        $warga = Warga::where('user_id', $user->id)->first();
        if (!$warga || $berkas->permohonan->pemohon_warga_id != $warga->warga_id) {
            return abort(403, 'Anda hanya dapat melihat berkas permohonan sendiri.');
        }
    }

    return view('pages.berkas-persyaratan.show', compact('berkas', 'mediaFiles'));
}
    /**
     * Menampilkan form edit berkas
     */
    public function edit($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa edit
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat mengedit berkas.');
        }

        $berkas = BerkasPersyaratan::with('permohonan')->findOrFail($id);

        // Ambil semua file media untuk berkas ini
        $mediaFiles = Media::where('ref_table', 'berkas_persyaratan')
                          ->where('ref_id', $id)
                          ->orderBy('sort_order')
                          ->get();

        return view('pages.berkas-persyaratan.edit', compact('berkas', 'mediaFiles'));
    }

    /**
     * Update berkas
     */
    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa update
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat mengupdate berkas.');
        }

        $berkas = BerkasPersyaratan::findOrFail($id);

        $request->validate([
            'nama_berkas' => 'required|string|max:255',
            'valid' => 'nullable|boolean',
            'foto_berita_acara.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,webp|max:5120',
        ]);

        $data = [
            'nama_berkas' => $request->nama_berkas,
            'valid' => $request->boolean('valid') ?? $berkas->valid,
        ];

        // ===== UPLOAD FILE BARU =====
        if ($request->hasFile('foto_berita_acara')) {
            // Hitung file yang sudah ada
            $existingCount = Media::where('ref_table', 'berkas_persyaratan')
                                 ->where('ref_id', $id)
                                 ->count();

            foreach ($request->file('foto_berita_acara') as $index => $file) {
                if ($file->isValid()) {
                    $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                    $file->storeAs('uploads/berkas_persyaratan', $fileName, 'public');

                 // In update() method:
Media::create([
    'ref_table' => 'berkas_persyaratan',
    'ref_id' => $berkas->berkas_id,
    'file_name' => $fileName,
    'file_url' => 'uploads/berkas_persyaratan/' . $fileName, // Add this line
    'caption' => $request->nama_berkas . ' - Baru',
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
                    Storage::disk('public')->delete('uploads/berkas_persyaratan/' . $media->file_name);
                    // Hapus dari database
                    $media->delete();
                }
            }
        }

        $berkas->update($data);

        return redirect()->route('berkas-persyaratan.index', $berkas->permohonan_id)
                        ->with('success', 'Berkas berhasil diperbarui.');
    }

    /**
     * Update validasi berkas
     */
    public function updateValidasi(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa validasi
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat memvalidasi berkas.');
        }

        $request->validate([
            'valid' => 'required|boolean',
        ]);

        $berkas = BerkasPersyaratan::findOrFail($id);
        $berkas->update(['valid' => $request->valid]);

        return response()->json([
            'success' => true,
            'message' => 'Status validasi berhasil diperbarui.',
            'valid' => $berkas->valid
        ]);
    }

    /**
     * Hapus berkas
     */
    public function destroy($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Hanya admin/petugas yang bisa hapus
        if (!$user->isSuperAdmin() && !$user->isPetugas()) {
            return abort(403, 'Hanya Admin/Petugas yang dapat menghapus berkas.');
        }

        $berkas = BerkasPersyaratan::findOrFail($id);
        $permohonanId = $berkas->permohonan_id;

        // Hapus file media terkait sebelum hapus kejadian
        $mediaFiles = Media::where('ref_table', 'berkas_persyaratan')
                          ->where('ref_id', $id)
                          ->get();

        foreach ($mediaFiles as $media) {
            Storage::disk('public')->delete('uploads/berkas_persyaratan/' . $media->file_name);
            $media->delete();
        }

        $berkas->delete();

        return redirect()->route('berkas-persyaratan.index', $permohonanId)
                        ->with('success', 'Berkas berhasil dihapus.');
    }
}