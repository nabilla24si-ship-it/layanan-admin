@extends('layouts.admin.app')

@section('title', 'Data Permohonan Surat')

@section('breadcrumb-items')
    <li class="breadcrumb-item active">Permohonan Surat</li>
@endsection

@section('page-title', 'Data Permohonan Surat')
@section('page-description', 'Kelola semua permohonan surat')

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('permohonan-surat.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Tambah Permohonan
        </a>
        @if(request()->anyFilled(['search', 'status', 'jenis_surat', 'tanggal_mulai', 'tanggal_selesai']))
        <a href="{{ route('permohonan-surat.index') }}" class="btn btn-outline-secondary">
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
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['total'] }}</h4>
                            <small>Total</small>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['draf'] }}</h4>
                            <small>Draf</small>
                        </div>
                        <i class="fas fa-clock fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['diproses'] }}</h4>
                            <small>Diproses</small>
                        </div>
                        <i class="fas fa-spinner fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['selesai'] }}</h4>
                            <small>Selesai</small>
                        </div>
                        <i class="fas fa-check-circle fa-2x opacity-50"></i>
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
            <form method="GET" action="{{ route('permohonan-surat.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" 
                               value="{{ request('search') }}" 
                               placeholder="Cari no. pemohonan/nama/jenis...">
                    </div>
                    
                    <div class="col-md-2">
                        <select name="status" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            @foreach($statusList as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="jenis_surat" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Jenis Surat</option>
                            @foreach($jenisSuratList as $jenis)
                                <option value="{{ $jenis->jenis_id }}" {{ request('jenis_surat') == $jenis->jenis_id ? 'selected' : '' }}>
                                    {{ $jenis->kode }} - {{ $jenis->nama_jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <input type="date" name="tanggal_mulai" class="form-control"
                               value="{{ request('tanggal_mulai') }}" 
                               placeholder="Dari Tanggal"
                               onchange="this.form.submit()">
                    </div>

                    <div class="col-md-2">
                        <input type="date" name="tanggal_selesai" class="form-control"
                               value="{{ request('tanggal_selesai') }}" 
                               placeholder="Sampai Tanggal"
                               onchange="this.form.submit()">
                    </div>
                </div>

                <!-- Active Filters Info -->
                @if(request()->anyFilled(['search', 'status', 'jenis_surat', 'tanggal_mulai', 'tanggal_selesai']))
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-info py-2 mb-0">
                            <small>
                                <i class="fas fa-filter me-1"></i>
                                Filter aktif: 
                                @if(request('search'))
                                    <span class="badge bg-primary me-1">{{ request('search') }}</span>
                                @endif
                                @if(request('status'))
                                    <span class="badge bg-primary me-1">{{ ucfirst(request('status')) }}</span>
                                @endif
                                @if(request('jenis_surat'))
                                    @php
                                        $selectedJenis = $jenisSuratList->firstWhere('jenis_id', request('jenis_surat'));
                                    @endphp
                                    <span class="badge bg-primary me-1">{{ $selectedJenis->kode ?? '' }}</span>
                                @endif
                                @if(request('tanggal_mulai') || request('tanggal_selesai'))
                                    <span class="badge bg-primary me-1">
                                        {{ request('tanggal_mulai') ?? 'Awal' }} - {{ request('tanggal_selesai') ?? 'Akhir' }}
                                    </span>
                                @endif
                                <a href="{{ route('permohonan-surat.index') }}" class="text-danger ms-2">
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

    <!-- Permohonan Surat Table -->
    <div class="card border-0 shadow">
        <div class="card-header bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Daftar Permohonan Surat</h6>
                <span class="badge bg-primary">
                    {{ $permohonans->total() }} Data
                </span>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>No. Permohonan</th>
                            <th>Pemohon</th>
                            <th>Jenis Surat</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($permohonans as $permohonan)
                        <tr>
                            <td>{{ $loop->iteration + ($permohonans->currentPage() - 1) * $permohonans->perPage() }}</td>
                            <td>
                                <strong>{{ $permohonan->nomor_pemohonan }}</strong>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-2">
                                        <div class="avatar-initial bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 28px; height: 28px;">
                                            {{ strtoupper(substr($permohonan->pemohon->nama ?? '?', 0, 1)) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div>{{ $permohonan->pemohon->nama ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $permohonan->pemohon->nik ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <span class="badge bg-info">
                                        {{ $permohonan->jenisSurat->kode ?? '-' }}
                                    </span>
                                    <div class="small text-muted">{{ $permohonan->jenisSurat->nama_jenis ?? 'N/A' }}</div>
                                </div>
                            </td>
                            <td>
                                <small>{{ $permohonan->tanggal_pengajuan->format('d/m/Y') }}</small>
                                <div class="small text-muted">{{ $permohonan->tanggal_pengajuan->format('H:i') }}</div>
                            </td>
                            <td>
                                @php
                                    $statusInfo = $permohonan->status_label;
                                @endphp
                                <span class="badge bg-{{ $statusInfo['class'] }}">
                                    {{ $statusInfo['text'] }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('permohonan-surat.show', $permohonan->permohonan_id) }}" 
                                       class="btn btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('permohonan-surat.edit', $permohonan->permohonan_id) }}" 
                                       class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('permohonan-surat.destroy', $permohonan->permohonan_id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger" 
                                                title="Hapus"
                                                onclick="return confirm('Yakin hapus permohonan {{ $permohonan->nomor_pemohonan }}?')">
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
                                    <h5>Tidak ada data permohonan surat</h5>
                                    <p>
                                        @if(request()->anyFilled(['search', 'status', 'jenis_surat', 'tanggal_mulai', 'tanggal_selesai']))
                                            Permohonan surat tidak ditemukan dengan filter yang dipilih
                                        @else
                                            Belum ada data permohonan surat
                                        @endif
                                    </p>
                                    @if(request()->anyFilled(['search', 'status', 'jenis_surat', 'tanggal_mulai', 'tanggal_selesai']))
                                        <a href="{{ route('permohonan-surat.index') }}" class="btn btn-primary">
                                            <i class="fas fa-refresh me-2"></i>Reset Filter
                                        </a>
                                    @else
                                        <a href="{{ route('permohonan-surat.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>Tambah Permohonan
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
            @if($permohonans->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
                    <small class="text-muted">
                        Menampilkan {{ $permohonans->firstItem() ?? 0 }} - {{ $permohonans->lastItem() ?? 0 }} 
                        dari {{ $permohonans->total() }} permohonan
                    </small>
                </div>
                <div>
                    {{ $permohonans->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .avatar-initial {
        font-weight: 600;
        font-size: 12px;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem !important;
    }
    
    .badge {
        font-size: 0.75em;
        padding: 0.4em 0.8em;
    }
    
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.125);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto submit search with delay
        let searchTimer;
        const searchInput = document.querySelector('input[name="search"]');
        
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    this.form.submit();
                }, 500);
            });
        }

        // Confirm delete
        const deleteForms = document.querySelectorAll('form[action*="permohonan-surat.destroy"]');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Yakin ingin menghapus permohonan surat ini?')) {
                    e.preventDefault();
                }
            });
        });

        // Tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush