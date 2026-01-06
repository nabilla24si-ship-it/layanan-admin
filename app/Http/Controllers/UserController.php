<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Intervention\Image\Facades\Image;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat mengakses halaman ini.');
        }

        // Query dasar
        $query = User::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        // Sort functionality
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // Pagination
        $users = $query->paginate(12)->withQueryString();

        // Hitung statistik TANPA is_active
        $stats = [
            'total' => User::count(),
            'superadmin' => User::where('role', 'superadmin')->count(),
            'petugas' => User::where('role', 'petugas')->count(),
            'warga' => User::where('role', 'warga')->count(),
        ];

        return view('pages.user.index', compact('users', 'stats'));
    }

    public function create()
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat mengakses halaman ini.');
        }

        return view('pages.user.create');
    }

    public function store(Request $request)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat mengakses halaman ini.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:superadmin,petugas,warga',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $data = $request->only(['name', 'email', 'role']);
        $data['password'] = Hash::make($request->password);
        $data['email_verified_at'] = now();

        // Create user
        $user = User::create($data);

        // ===== UPLOAD FOTO PROFIL =====
        if ($request->hasFile('foto_profil')) {
            $this->uploadFotoProfil($request->file('foto_profil'), $user);
        }

        return redirect()->route('user.index')->with('success', 'Penambahan Data Berhasil!');
    }

    public function show(string $id)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat mengakses halaman ini.');
        }

        $user = User::with('media')->findOrFail($id);
        
        // Ambil foto profil user
        $fotoProfil = $user->getFotoProfilAttribute();
        
        return view('pages.user.show', compact('user', 'fotoProfil'));
    }

   public function edit(string $id)
{
    if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
        return abort(403, 'Hanya Super Administrator yang dapat mengakses halaman ini.');
    }

    $user = User::with('media')->findOrFail($id); // UBAH $dataUser menjadi $user
    
    // Ambil foto profil user
    $fotoProfil = $user->getFotoProfilAttribute();

    return view('pages.user.edit', compact('user', 'fotoProfil')); // UBAH $dataUser menjadi $user
}

    public function update(Request $request, string $id)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat mengakses halaman ini.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'role' => 'required|in:superadmin,petugas,warga',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'delete_foto' => 'nullable|boolean',
        ]);

        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // ===== UPLOAD/HAPUS FOTO PROFIL =====
        if ($request->has('delete_foto') && $request->delete_foto) {
            $this->deleteFotoProfil($user);
        } elseif ($request->hasFile('foto_profil')) {
            // Hapus foto lama dulu
            $this->deleteFotoProfil($user);
            // Upload foto baru
            $this->uploadFotoProfil($request->file('foto_profil'), $user);
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat mengakses halaman ini.');
        }

        // Cegah user menghapus diri sendiri
        if (auth()->id() == $id) {
            return redirect()->route('user.index')->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $user = User::findOrFail($id);
        
        // Hapus foto profil jika ada
        $this->deleteFotoProfil($user);
        
        $user->delete();

        return redirect()->route('user.index')->with('success', 'Data Berhasil Dihapus');
    }

    /**
     * Upload foto profil user
     */
    private function uploadFotoProfil($file, $user)
    {
        try {
            // LOG untuk debugging
            \Log::info('=== MULAI UPLOAD FOTO PROFIL ===');
            \Log::info('User ID: ' . $user->id);
            \Log::info('File Name: ' . $file->getClientOriginalName());
            \Log::info('File Size: ' . $file->getSize());
            \Log::info('File Type: ' . $file->getMimeType());
            
            // Validasi ukuran file (max 2MB)
            if ($file->getSize() > 2 * 1024 * 1024) {
                \Log::error('File terlalu besar');
                return false;
            }
            
            // Validasi tipe file
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/jpg'];
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                \Log::error('Tipe file tidak diizinkan: ' . $file->getMimeType());
                return false;
            }
            
            // Generate nama file unik
            $extension = $file->getClientOriginalExtension();
            $fileName = 'foto_profil_' . $user->id . '_' . time() . '.' . $extension;
            $path = 'users/foto_profil/';
            
            \Log::info('Generated filename: ' . $fileName);
            
            // Buat direktori jika belum ada
            Storage::disk('public')->makeDirectory($path);
            
            // Upload file ASLI tanpa kompresi
            $filePath = $file->storeAs($path, $fileName, 'public');
            
            \Log::info('File stored at: ' . $filePath);
            
            // Verifikasi file tersimpan
            if (!Storage::disk('public')->exists($filePath)) {
                \Log::error('File tidak tersimpan di storage');
                return false;
            }
            
            // Simpan ke tabel media
            $media = Media::updateOrCreate(
                [
                    'ref_table' => 'users',
                    'ref_id' => $user->id,
                ],
                [
                    'file_name' => $fileName,
                    'caption' => 'Foto Profil - ' . $user->name,
                    'mime_type' => $file->getMimeType(),
                    'sort_order' => 0,
                ]
            );
            
            \Log::info('Media record ID: ' . $media->id);
            \Log::info('=== UPLOAD BERHASIL ===');
            
            return true;
            
        } catch (\Exception $e) {
            \Log::error('ERROR UPLOAD: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return false;
        }
    }

    /**
     * Hapus foto profil user
     */
    private function deleteFotoProfil($user)
    {
        $media = Media::where('ref_table', 'users')
                     ->where('ref_id', $user->id)
                     ->first();
        
        if ($media) {
            // Hapus file dari storage
            $filePath = 'users/foto_profil/' . $media->file_name;
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            
            // Hapus record dari database
            $media->delete();
        }
    }

    /**
     * Reset password user
     */
    public function resetPassword(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return abort(403, 'Hanya Super Administrator yang dapat mereset password.');
        }

        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::findOrFail($id);
        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->back()->with('success', 'Password berhasil direset.');
    }

    /**
     * Upload foto profil via AJAX
     */
    public function uploadFotoProfilAjax(Request $request, $id)
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $user = User::findOrFail($id);

        // Hapus foto lama jika ada
        $this->deleteFotoProfil($user);

        // Upload foto baru
        $success = $this->uploadFotoProfil($request->file('foto_profil'), $user);

        if ($success) {
            $fotoUrl = $user->fresh()->getFotoProfilAttribute();
            
            return response()->json([
                'success' => true,
                'message' => 'Foto profil berhasil diupload.',
                'foto_url' => $fotoUrl
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengupload foto profil.'
        ], 500);
    }
}