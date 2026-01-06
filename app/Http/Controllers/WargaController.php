<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warga;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 

class WargaController extends Controller
{
    public function index(Request $request)
{
    if (!auth()->check()) {
        return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
    }

    $user = Auth::user();

    // Warga tidak bisa akses halaman data warga
    if ($user->isWarga()) {
        return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengakses data warga.');
    }

    // Query dasar
    $query = Warga::query();

    // Search functionality
    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('nama', 'like', "%{$search}%")
             
              ->orWhere('no_ktp', 'like', "%{$search}%")
              ->orWhere('pekerjaan', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // Filter by jenis kelamin
    if ($request->filled('jenis_kelamin')) {
        $query->where('jenis_kelamin', $request->input('jenis_kelamin'));
    }

    // Filter by agama
    if ($request->filled('agama')) {
        $query->where('agama', $request->input('agama'));
    }

    // Order by
    $query->orderBy('created_at', 'desc');

    // Pagination
    $warga = $query->paginate(12)->withQueryString();

    return view('pages.warga.index', compact('warga'));
}
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Warga tidak bisa create warga
        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat menambah data warga.');
        }

        return view('pages.warga.create');
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Warga tidak bisa store warga
        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat menambah data warga.');
        }

        $validated = $request->validate([
            'no_ktp' => 'required|unique:warga,no_ktp',
            'nama' => 'required|string|max:100',

            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:100',
            'telp' => 'required|string|max:20',
            'email' => 'required|email|unique:warga,email',
        ]);

        Warga::create($validated);

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Warga tidak bisa edit warga
        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengedit data warga.');
        }

        $warga = Warga::findOrFail($id);
        return view('pages.warga.edit', compact('warga'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth.index')->withErrors('Silahkan login terlebih dahulu!');
        }

        $user = Auth::user();

        // Warga tidak bisa update warga
        if ($user->isWarga()) {
            return abort(403, 'Hanya Super Administrator dan Petugas yang dapat mengupdate data warga.');
        }

        $warga = Warga::findOrFail($id);

        $validated = $request->validate([
            'no_ktp' => 'required|unique:warga,no_ktp,' . $id . ',warga_id',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:100',
            'telp' => 'required|string|max:20',
            'email' => 'required|email|unique:warga,email,' . $id . ',warga_id',
        ]);

        $warga->update($validated);

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil diperbarui.');
    }

 public function destroy($id)
{
    // Dapatkan user yang sedang login
    $user = Auth::user();
    
    if (!$user || !$user->isSuperAdmin()) {
        return abort(403, 'Hanya Super Administrator yang dapat menghapus data warga.');
    }

    $warga = Warga::findOrFail($id);
    
    try {
        // Hapus data terkait terlebih dahulu
        DB::table('riwayat_status_surat')
            ->where('petugas_warga_id', $id)
            ->delete();
        
        $warga->delete();
        
        return redirect()->route('warga.index')
            ->with('success', 'Data warga berhasil dihapus.');
            
    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Gagal menghapus data warga: ' . $e->getMessage());
    }
}
    public function show($id)
{
    $warga = Warga::findOrFail($id);
    return view('pages.warga.show', compact('warga'));
}
}
