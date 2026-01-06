@extends('layouts.admin.app')

@section('title', 'Dashboard - Layanan Mandiri Desa')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4">Dashboard</h2>
        <p class="mb-0">Selamat datang di sistem Layanan Mandiri Desa</p>
    </div>
    @if($role == 'warga')
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('permohonan-surat.create') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center">
            <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Buat Permohonan Baru
        </a>
    </div>
    @endif
</div>

<!-- Stats Cards -->
@if(isset($role) && ($role == 'superadmin' || $role == 'petugas'))
<div class="row">
    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-primary rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h5 text-gray-400 mb-0">Total Permohonan</h2>
                            <h3 class="fw-extrabold mb-2">{{ $totalPermohonan }}</h3>
                        </div>
                        <small class="d-flex align-items-center text-gray-500">
                            Total seluruh permohonan
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-secondary rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm7-1a1 1 0 11-2 0 1 1 0 012 0zm-.464 5.535a1 1 0 10-1.415-1.414 3 3 0 01-4.242 0 1 1 0 00-1.415 1.414 5 5 0 007.072 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h5 text-gray-400 mb-0">Permohonan Diajukan</h2>
                            <h3 class="fw-extrabold mb-2">{{ $permohonanPending }}</h3>
                        </div>
                        <small class="d-flex align-items-center text-gray-500">
                            Menunggu proses
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-tertiary rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h5 text-gray-400 mb-0">Permohonan Selesai</h2>
                            <h3 class="fw-extrabold mb-2">{{ $permohonanSelesai }}</h3>
                        </div>
                        <small class="d-flex align-items-center text-gray-500">
                            Sudah diproses
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-success rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h5 text-gray-400 mb-0">Total Warga</h2>
                            <h3 class="fw-extrabold mb-2">{{ $totalWarga }}</h3>
                        </div>
                        <small class="d-flex align-items-center text-gray-500">
                            Terdaftar di sistem
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@elseif($role == 'warga')
<div class="row">
    <div class="col-12 col-sm-6 col-xl-4 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-primary rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h5 text-gray-400 mb-0">Permohonan Saya</h2>
                            <h3 class="fw-extrabold mb-2">{{ $permohonanSaya }}</h3>
                        </div>
                        <small class="d-flex align-items-center text-gray-500">
                            Total permohonan
                        </small>
                    </div>
                </div>
            </div>
</div>
    </div>

    <div class="col-12 col-sm-6 col-xl-4 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-success rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h5 text-gray-400 mb-0">Diterima</h2>
                            <h3 class="fw-extrabold mb-2">{{ $permohonanDiterima }}</h3>
                        </div>
                        <small class="d-flex align-items-center text-gray-500">
                            Sudah disetujui
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-4 mb-4">
        <div class="card border-0 shadow">
            <div class="card-body">
                <div class="row d-block d-xl-flex align-items-center">
                    <div class="col-12 col-xl-5 text-xl-center mb-3 mb-xl-0 d-flex align-items-center justify-content-xl-center">
                        <div class="icon-shape icon-shape-warning rounded me-4 me-sm-0">
                            <svg class="icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 100-2 1 1 0 000 2zm7-1a1 1 0 11-2 0 1 1 0 012 0zm-.464 5.535a1 1 0 10-1.415-1.414 3 3 0 01-4.242 0 1 1 0 00-1.415 1.414 5 5 0 007.072 0z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 px-xl-0">
                        <div class="d-none d-sm-block">
                            <h2 class="h5 text-gray-400 mb-0">Diajukan</h2>
                            <h3 class="fw-extrabold mb-2">{{ $permohonanPending }}</h3>
                        </div>
                        <small class="d-flex align-items-center text-gray-500">
                            Menunggu proses
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recent Activities -->
<div class="card border-0 shadow">
    <div class="card-header border-bottom d-flex align-items-center justify-content-between">
        <h2 class="fs-5 fw-bold mb-0">Aktivitas Terbaru</h2>
        @if($role == 'warga')
        <a href="{{ route('permohonan-surat.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
        @endif
    </div>
    <div class="card-body">
        @if($role == 'superadmin' || $role == 'petugas')
        <!-- Tampilkan semua permohonan terbaru untuk admin/petugas -->
        <div class="table-responsive">
            <table class="table table-centered table-nowrap mb-0 rounded">
                <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start">#</th>
                        <th class="border-0">Jenis Surat</th>
                        <th class="border-0">Pemohon</th>
                        <th class="border-0">Tanggal</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                  @php
    $recentPermohonan = \App\Models\PermohonanSurat::with(['jenisSurat', 'pemohon']) 
        ->latest()
        ->take(5)
        ->get();
@endphp

                    @forelse($recentPermohonan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->jenisSurat->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->pemohon->nama ?? '-' }}</td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($item->status == 'draft')
                            <span class="badge bg-secondary">Draft</span>
                            @elseif($item->status == 'diajukan')
                            <span class="badge bg-info">Diajukan</span>
                            @elseif($item->status == 'diproses')
                            <span class="badge bg-primary">Diproses</span>
                            @elseif($item->status == 'selesai')
                            <span class="badge bg-success">Selesai</span>
                            @elseif($item->status == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                            @else
                            <span class="badge bg-secondary">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('permohonan-surat.show', $item->permohonan_id) }}" class="btn btn-sm btn-info">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data permohonan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @else
        <!-- Tampilkan permohonan terbaru untuk warga -->
        <div class="table-responsive">
            <table class="table table-centered table-nowrap mb-0 rounded">
                <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start">#</th>
                        <th class="border-0">Jenis Surat</th>
                        <th class="border-0">Tanggal</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $recentPermohonan = \App\Models\PermohonanSurat::with('jenisSurat')
                            ->where('pemohon_warga_id', $warga->warga_id)
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp

                    @forelse($recentPermohonan as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->jenisSurat->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if($item->status == 'draft')
                            <span class="badge bg-secondary">Draft</span>
                            @elseif($item->status == 'diajukan')
                            <span class="badge bg-info">Diajukan</span>
                            @elseif($item->status == 'diproses')
                            <span class="badge bg-primary">Diproses</span>
                            @elseif($item->status == 'selesai')
                            <span class="badge bg-success">Selesai</span>
                            @elseif($item->status == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                            @else
                            <span class="badge bg-secondary">{{ $item->status }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('permohonan-surat.show', $item->permohonan_id) }}" class="btn btn-sm btn-info">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada permohonan surat</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

<!-- Quick Stats -->
<div class="row mt-4">
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow">
            <div class="card-header border-bottom">
                <h2 class="fs-5 fw-bold mb-0">Statistik Bulan Ini</h2>
            </div>
            <div class="card-body">
                @php
                    $currentMonth = now()->month;
                    $currentYear = now()->year;

                    if($role == 'superadmin' || $role == 'petugas') {
                        $monthlyTotal = \App\Models\PermohonanSurat::whereMonth('created_at', $currentMonth)
                            ->whereYear('created_at', $currentYear)
                            ->count();

                        $monthlyCompleted = \App\Models\PermohonanSurat::whereMonth('created_at', $currentMonth)
                            ->whereYear('created_at', $currentYear)
                            ->where('status', 'selesai')
                            ->count();

                        $monthlyPending = \App\Models\PermohonanSurat::whereMonth('created_at', $currentMonth)
                            ->whereYear('created_at', $currentYear)
                            ->where('status', 'diajukan') // Ganti 'pending' dengan 'diajukan'
                            ->count();
                    } else {
                        $monthlyTotal = \App\Models\PermohonanSurat::where('pemohon_warga_id', $warga->warga_id)
                            ->whereMonth('created_at', $currentMonth)
                            ->whereYear('created_at', $currentYear)
                            ->count();

                        $monthlyCompleted = \App\Models\PermohonanSurat::where('pemohon_warga_id', $warga->warga_id)
                            ->whereMonth('created_at', $currentMonth)
                            ->whereYear('created_at', $currentYear)
                            ->where('status', 'selesai')
                            ->count();

                        $monthlyPending = \App\Models\PermohonanSurat::where('pemohon_warga_id', $warga->warga_id)
                            ->whereMonth('created_at', $currentMonth)
                            ->whereYear('created_at', $currentYear)
                            ->where('status', 'diajukan') // Ganti 'pending' dengan 'diajukan'
                            ->count();
                    }
                @endphp

                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="fw-extrabold">{{ $monthlyTotal }}</h3>
                            <p class="text-gray-500 mb-0">Total Permohonan</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <h3 class="fw-extrabold">{{ $monthlyCompleted }}</h3>
                            <p class="text-gray-500 mb-0">Selesai</p>
                        </div>
                    </div>
                </div>
                <div class="progress mt-3">
                    @php
                        $completionRate = $monthlyTotal > 0 ? ($monthlyCompleted / $monthlyTotal) * 100 : 0;
                    @endphp
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $completionRate }}%" aria-valuenow="{{ $completionRate }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-gray-500 mt-2">Tingkat penyelesaian: {{ number_format($completionRate, 1) }}%</small>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 mt-4 mt-md-0">
        <div class="card border-0 shadow">
            <div class="card-header border-bottom">
                <h2 class="fs-5 fw-bold mb-0">Jenis Surat Tersedia</h2>
            </div>
            <div class="card-body">
                @php
                    $jenisSurat = \App\Models\JenisSurat::all();
                @endphp

                <ul class="list-group list-group-flush">
                    @forelse($jenisSurat as $jenis)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <span>{{ $jenis->nama_jenis ?? $jenis->nama_surat ?? '-' }}</span>
                        @if($role == 'warga')
                        <a href="{{ route('permohonan-surat.create') }}" class="btn btn-sm btn-outline-primary">Ajukan</a>
                        @endif
                    </li>
                    @empty
                    <li class="list-group-item px-0 text-center">Tidak ada jenis surat tersedia</li>
                    @endforelse
                </ul>

                @if($role == 'superadmin' || $role == 'petugas')
                <div class="mt-3">
                    <a href="{{ route('jenis-surat.index') }}" class="btn btn-sm btn-outline-secondary w-100">Lihat Semua Jenis Surat</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush