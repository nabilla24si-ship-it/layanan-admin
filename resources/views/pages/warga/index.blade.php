@extends('layouts.admin.app')

@section('title', 'Data Warga')

@section('breadcrumb-items')
    <li class="breadcrumb-item active">Data Warga</li>
@endsection

@section('page-title', 'Data Warga')
@section('page-description', 'Kelola data warga desa')

@section('page-actions')
    <a href="{{ route('warga.create') }}" class="btn btn-success">
        <i class="fas fa-plus me-2"></i>Tambah Warga
    </a>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('warga.index') }}" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               value="{{ request('search') }}" placeholder="Cari nama/no KTP...">
                    </div>
                    <div class="col-md-3">
                        <select name="jenis_kelamin" class="form-select">
                            <option value="">Semua Jenis Kelamin</option>
                            <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="agama" class="form-select">
                            <option value="">Semua Agama</option>
                            <option value="Islam" {{ request('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ request('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ request('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ request('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ request('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ request('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr class="table-primary">
                            <th class="ps-3" width="60">No</th>
                            <th>Nama</th>
                            <th>No KTP</th>
                            <th width="120">Jenis Kelamin</th>
                            <th width="120">Agama</th>
                            <th class="text-center" width="140">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($warga as $item)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration + ($warga->currentPage() - 1) * $warga->perPage() }}</td>
                            <td class="fw-medium">{{ $item->nama }}</td>
                            <td>
                                <span class="text-primary fw-bold">{{ $item->no_ktp }}</span>
                            </td>
                            <td>
                                @if($item->jenis_kelamin == 'L')
                                    <span class="badge bg-primary px-3 py-1">
                                        <i class="fas fa-male me-1"></i> L
                                    </span>
                                @else
                                    <span class="badge bg-danger px-3 py-1">
                                        <i class="fas fa-female me-1"></i> P
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-success text-white px-3 py-1">{{ $item->agama }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('warga.show', $item->warga_id) }}" 
                                       class="btn btn-sm" 
                                       title="Detail"
                                       style="border: 2px solid #17a2b8; color: #17a2b8;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('warga.edit', $item->warga_id) }}" 
                                       class="btn btn-sm" 
                                       title="Edit"
                                       style="border: 2px solid #ffc107; color: #ffc107;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('warga.destroy', $item->warga_id) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm" 
                                                title="Hapus"
                                                style="border: 2px solid #dc3545; color: #dc3545;"
                                                onclick="return confirm('Yakin hapus data warga ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-2x mb-3"></i>
                                    <p>Tidak ada data warga ditemukan</p>
                                    @if(request()->anyFilled(['search', 'jenis_kelamin', 'agama']))
                                        <a href="{{ route('warga.index') }}" class="btn btn-sm btn-outline-primary">
                                            Reset Filter
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINATION -->
            @if($warga->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <div class="text-muted small">
                    Menampilkan {{ $warga->firstItem() ?? 0 }} - {{ $warga->lastItem() ?? 0 }} 
                    dari {{ $warga->total() }} data
                </div>
                
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0">
                        {{-- Previous Page Link --}}
                        @if($warga->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $warga->previousPageUrl() }}">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach($warga->getUrlRange(1, $warga->lastPage()) as $page => $url)
                            @if($page == $warga->currentPage())
                                <li class="page-item active">
                                    <span class="page-link bg-primary border-primary">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link text-primary" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if($warga->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $warga->nextPageUrl() }}">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .card {
        border: 1px solid #dee2e6;
        background-color: #ffffff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .table-primary {
        background-color: #e3f2fd !important;
    }
    
    .table-primary th {
        border-bottom: 2px solid #1976d2;
        color: #1976d2;
        font-weight: 600;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }
    
    /* AKSI DENGAN BORDER WARNA */
    .btn-sm {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 16px;
        background-color: white;
        transition: all 0.3s ease;
    }
    
    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
  
    
    
    .text-primary {
        color: #1976d2 !important;
    }
    
    /* Pagination Styles */
    .page-link {
        color: #1976d2;
        border: 1px solid #1976d2;
        padding: 6px 12px;
    }
    
    .page-item.active .page-link {
        background-color: #1976d2;
        border-color: #1976d2;
        color: white;
    }
    
    .page-link:hover {
        background-color: #e3f2fd;
    }
    
    .border-top {
        border-top: 2px solid #e0e0e0 !important;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #1976d2;
        box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto submit filter select
        const filterSelects = document.querySelectorAll('select[name="jenis_kelamin"], select[name="agama"]');
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                this.form.submit();
            });
        });
    });
</script>
@endpush