@extends('layouts.admin.app')

@section('title', 'Data Jenis Surat')

@section('breadcrumb-items')
    <li class="breadcrumb-item active">Jenis Surat</li>
@endsection

@section('page-title', 'Data Jenis Surat')
@section('page-description', 'Kelola semua jenis surat yang tersedia')

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('jenis-surat.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Tambah Jenis Surat
        </a>
        @if(request()->anyFilled(['search', 'kode', 'syarat']))
        <a href="{{ route('jenis-surat.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-refresh me-2"></i>Reset Filter
        </a>
        @endif
    </div>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2"></i>
                <div>
                    <h6 class="mb-1">Sukses!</h6>
                    <p class="mb-0">{{ session('success') }}</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div>
                    <h6 class="mb-1">Error!</h6>
                    <p class="mb-0">{{ session('error') }}</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 col-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['total'] ?? 0 }}</h4>
                            <small>Total Jenis</small>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['with_syarat'] ?? 0 }}</h4>
                            <small>Dengan Syarat</small>
                        </div>
                        <i class="fas fa-list-check fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['total_permohonan'] ?? 0 }}</h4>
                            <small>Total Permohonan</small>
                        </div>
                        <i class="fas fa-chart-bar fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Search -->
    <div class="card border-0 shadow mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filter & Pencarian
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('jenis-surat.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               value="{{ request('search') }}" 
                               placeholder="Cari kode atau nama jenis...">
                    </div>
                    
                    <div class="col-md-3">
                        <select name="kode" class="form-select">
                            <option value="">Semua Kode</option>
                            @foreach(['SKTM', 'SKU', 'SKK', 'SKL', 'SKP', 'SKD', 'SKKM', 'SKBM', 'SKPH', 'SKM', 'SKT', 'SKGG'] as $kode)
                                <option value="{{ $kode }}" {{ request('kode') == $kode ? 'selected' : '' }}>
                                    {{ $kode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="syarat" class="form-select">
                            <option value="">Semua Syarat</option>
                            <option value="with" {{ request('syarat') == 'with' ? 'selected' : '' }}>Dengan Syarat</option>
                            <option value="without" {{ request('syarat') == 'without' ? 'selected' : '' }}>Tanpa Syarat</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i> Cari
                        </button>
                    </div>
                </div>

                <!-- Active Filters Info -->
                @if(request()->anyFilled(['search', 'kode', 'syarat']))
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-info py-2 mb-0">
                            <small>
                                <i class="fas fa-filter me-1"></i>
                                Filter aktif: 
                                @if(request('search'))
                                    <span class="badge bg-primary me-1">{{ request('search') }}</span>
                                @endif
                                @if(request('kode'))
                                    <span class="badge bg-primary me-1">Kode: {{ request('kode') }}</span>
                                @endif
                                @if(request('syarat') == 'with')
                                    <span class="badge bg-primary me-1">Dengan Syarat</span>
                                @endif
                                @if(request('syarat') == 'without')
                                    <span class="badge bg-primary me-1">Tanpa Syarat</span>
                                @endif
                                <a href="{{ route('jenis-surat.index') }}" class="text-danger ms-2">
                                    <i class="fas fa-times me-1"></i>Hapus semua filter
                                </a>
                            </small>
                        </div>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Jenis Surat Table -->
    <div class="card border-0 shadow">
        <div class="card-header bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Daftar Jenis Surat</h6>
                <span class="badge bg-primary">
                    {{ $surats->total() }} Data
                </span>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Nama Jenis Surat</th>
                            <th>Syarat</th>
                            <th>Permohonan</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($surats as $surat)
                        <tr>
                            <td>{{ $loop->iteration + ($surats->currentPage() - 1) * $surats->perPage() }}</td>
                            <td>
                                <span class="badge bg-primary fs-6">{{ $surat->kode }}</span>
                            </td>
                            <td>
                                <strong>{{ $surat->nama_jenis }}</strong>
                                @if($surat->masa_berlaku_hari)
                                <div class="small text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Berlaku {{ $surat->masa_berlaku_hari }} hari
                                </div>
                                @endif
                            </td>
                            <td>
                                @if(count($surat->syarat_list) > 0)
                                    <span class="badge bg-success">
                                        {{ count($surat->syarat_list) }} syarat
                                    </span>
                                @else
                                    <span class="badge bg-secondary">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $surat->permohonans_count ?? 0 }}</span>
                            </td>
                            <td>
                                <small>{{ $surat->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                   <a href="{{ route('jenis-surat.show', $surat->jenis_id) }}" 
           class="btn btn-info" 
           title="Detail">
            <i class="fas fa-eye"></i>
        </a>
                                    <a href="{{ route('jenis-surat.edit', $surat->jenis_id) }}" 
                                       class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('jenis-surat.destroy', $surat->jenis_id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger" 
                                                title="Hapus"
                                                onclick="return confirm('Yakin hapus jenis surat {{ $surat->nama_jenis }}?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-file-alt fa-3x mb-3"></i>
                                    <h5>Tidak ada data jenis surat</h5>
                                    <p>
                                        @if(request()->anyFilled(['search', 'kode', 'syarat']))
                                            Jenis surat tidak ditemukan dengan filter yang dipilih
                                        @else
                                            Belum ada data jenis surat
                                        @endif
                                    </p>
                                    @if(request()->anyFilled(['search', 'kode', 'syarat']))
                                        <a href="{{ route('jenis-surat.index') }}" class="btn btn-primary">
                                            <i class="fas fa-refresh me-2"></i>Reset Filter
                                        </a>
                                    @else
                                        <a href="{{ route('jenis-surat.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>Tambah Jenis Surat
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($surats->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $surats->links() }}
            </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
    
    .badge.bg-primary.fs-6 {
        font-size: 1rem !important;
        padding: 0.4rem 0.8rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    
    .card.bg-primary,
    .card.bg-warning,
    .card.bg-info {
        border: none;
        border-radius: 8px;
        transition: transform 0.2s;
    }
    
    .card.bg-primary:hover,
    .card.bg-warning:hover,
    .card.bg-info:hover {
        transform: translateY(-2px);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirm sebelum hapus
    const deleteForms = document.querySelectorAll('form[action*="jenis-surat"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus jenis surat ini?')) {
                e.preventDefault();
            }
        });
    });
    
    // Auto submit filter select
    const filterSelects = document.querySelectorAll('select[onchange*="submit"]');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
    
    // Highlight row saat hover
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'rgba(0, 123, 255, 0.05)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
</script>
@endpush