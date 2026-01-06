@isset($isAllView)
    @section('title', 'Semua Berkas Persyaratan')
    @section('page-title', 'Semua Berkas Persyaratan')
    @section('page-description', 'Kelola semua berkas persyaratan dari seluruh permohonan')
@else
    @section('title', 'Berkas Persyaratan - ' . $permohonan->nomor_pemohonan)
    @section('page-title', 'Berkas Persyaratan')
    @section('page-description', 'Berkas persyaratan untuk permohonan ' . $permohonan->nomor_pemohonan)
@endisset

@extends('layouts.admin.app')

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    @isset($isAllView)
        <li class="breadcrumb-item active">Semua Berkas Persyaratan</li>
    @else
        <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
        <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.show', $permohonan->permohonan_id) }}">{{ $permohonan->nomor_pemohonan }}</a></li>
        <li class="breadcrumb-item active">Berkas Persyaratan</li>
    @endisset
@endsection

@section('page-actions')
    @isset($isAllView)
        @if(request()->anyFilled(['valid', 'permohonan_id']))
        <a href="{{ route('berkas-persyaratan.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-refresh me-2"></i>Reset Filter
        </a>
        @endif
    @else
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
        <a href="{{ route('berkas-persyaratan.create', $permohonan->permohonan_id) }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Tambah Berkas
        </a>
        @endif
        <a href="{{ route('permohonan-surat.show', $permohonan->permohonan_id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Permohonan
        </a>
    @endisset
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

    <!-- Hanya tampilkan statistics jika semua berkas -->
    @isset($isAllView)
    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['total'] ?? 0 }}</h4>
                            <small>Total Berkas</small>
                        </div>
                        <i class="fas fa-file-alt fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['valid'] ?? 0 }}</h4>
                            <small>Valid</small>
                        </div>
                        <i class="fas fa-check-circle fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $stats['pending'] ?? 0 }}</h4>
                            <small>Pending</small>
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
                            <h4 class="mb-0">{{ $permohonanList->count() }}</h4>
                            <small>Permohonan</small>
                        </div>
                        <i class="fas fa-list fa-2x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Info Permohonan untuk view per permohonan -->
    <div class="card border-0 shadow mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0">
                <i class="fas fa-info-circle me-2"></i>Informasi Permohonan
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <strong>No. Permohonan:</strong><br>
                    <span class="text-primary">{{ $permohonan->nomor_pemohonan }}</span>
                </div>
                <div class="col-md-4">
                    <strong>Pemohon:</strong><br>
                    {{ $permohonan->pemohon->nama ?? 'N/A' }}
                </div>
                <div class="col-md-4">
                    <strong>Jenis Surat:</strong><br>
                    {{ $permohonan->jenisSurat->nama_jenis ?? 'N/A' }}
                </div>
            </div>
        </div>
    </div>
    @endisset

    <!-- Hanya tampilkan filter jika semua berkas -->
    @isset($isAllView)
    <!-- Filter -->
    <div class="card border-0 shadow mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filter Berkas
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('berkas-persyaratan.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="valid" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Status Validasi</option>
                            <option value="1" {{ request('valid') == '1' ? 'selected' : '' }}>Sudah Valid</option>
                            <option value="0" {{ request('valid') == '0' ? 'selected' : '' }}>Belum Valid</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <select name="permohonan_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Permohonan</option>
                            @foreach($permohonanList as $permohonanItem)
                                <option value="{{ $permohonanItem->permohonan_id }}"
                                    {{ request('permohonan_id') == $permohonanItem->permohonan_id ? 'selected' : '' }}>
                                    {{ $permohonanItem->nomor_pemohonan }} - {{ $permohonanItem->pemohon->nama ?? 'Tidak diketahui' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-2"></i> Filter
                        </button>
                    </div>
                </div>

                <!-- Active Filters Info -->
                @if(request()->anyFilled(['valid', 'permohonan_id']))
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-info py-2 mb-0">
                            <small>
                                <i class="fas fa-filter me-1"></i>
                                Filter aktif: 
                                @if(request('valid') == '1')
                                    <span class="badge bg-primary me-1">Status: Valid</span>
                                @endif
                                @if(request('valid') == '0')
                                    <span class="badge bg-primary me-1">Status: Belum Valid</span>
                                @endif
                                @if(request('permohonan_id'))
                                    @php
                                        $selectedPermohonan = $permohonanList->firstWhere('permohonan_id', request('permohonan_id'));
                                    @endphp
                                    <span class="badge bg-primary me-1">
                                        Permohonan: {{ $selectedPermohonan->nomor_pemohonan ?? '' }}
                                    </span>
                                @endif
                                <a href="{{ route('berkas-persyaratan.index') }}" class="text-danger ms-2">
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
    @endisset

    <!-- Berkas Table -->
    <div class="card border-0 shadow">
        <div class="card-header bg-light">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    @isset($isAllView)
                        Daftar Semua Berkas Persyaratan
                    @else
                        Daftar Berkas Persyaratan
                    @endisset
                </h6>
                <span class="badge bg-primary">
                    @isset($isAllView)
                        {{ $berkas->total() }} Data
                    @else
                        {{ $berkas->count() }} Berkas
                    @endisset
                </span>
            </div>
        </div>
        <div class="card-body">
            @if(isset($isAllView) ? $berkas->count() > 0 : $berkas->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Berkas</th>
                            @isset($isAllView)
                                <th>Permohonan</th>
                                <th>Pemohon</th>
                                <th>Jenis Surat</th>
                            @endisset
                            <th>Status Validasi</th>
                            <th>Jumlah File</th>
                            @isset($isAllView)
                                <th>Tanggal Upload</th>
                            @endif
                            <th>Aksi</th>
                        </tr>
                    </thead>
                   <tbody>
    @forelse ($berkas as $item)
    <tr>
        <td>
            @isset($isAllView)
                {{ ($loop->iteration + ($berkas->currentPage() - 1) * $berkas->perPage()) }}
            @else
                {{ $loop->iteration }}
            @endisset
        </td>
        <td>
            <strong>{{ $item->nama_berkas }}</strong>
        </td>
        @isset($isAllView)
            <td>
                {{ $item->permohonan->nomor_pemohonan }}
                <div class="small text-muted">
                    {{ $item->permohonan->jenisSurat->kode ?? '-' }}
                </div>
            </td>
            <td>
                <div class="d-flex align-items-center">
                    <div class="avatar-sm me-2">
                        <div class="avatar-initial bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 28px; height: 28px;">
                            {{ strtoupper(substr($item->permohonan->pemohon->nama ?? '?', 0, 1)) }}
                        </div>
                    </div>
                    <div>
                        <div>{{ $item->permohonan->pemohon->nama ?? 'Tidak diketahui' }}</div>
                        <small class="text-muted">{{ $item->permohonan->pemohon->nik ?? '' }}</small>
                    </div>
                </div>
            </td>
            <td>
                <span class="badge bg-info">
                    {{ $item->permohonan->jenisSurat->nama_jenis ?? 'N/A' }}
                </span>
            </td>
        @endisset
        <td>
            @if($item->valid)
                <span class="badge bg-success">
                    <i class="fas fa-check me-1"></i>Valid
                </span>
            @else
                <span class="badge bg-warning">
                    <i class="fas fa-clock me-1"></i>Pending
                </span>
            @endif
        </td>
        <td>
            <span class="badge bg-info">{{ $item->media->count() }} file</span>
        </td>
        @isset($isAllView)
            <td>
                <small>{{ $item->created_at->format('d/m/Y') }}</small>
                <div class="small text-muted">{{ $item->created_at->format('H:i') }}</div>
            </td>
        @endisset
        <td>
            <div class="btn-group btn-group-sm">
                <a href="{{ route('berkas-persyaratan.show', $item->berkas_id) }}" 
                   class="btn btn-info" title="Detail">
                    <i class="fas fa-eye"></i>
                </a>
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                <a href="{{ route('berkas-persyaratan.edit', $item->berkas_id) }}" 
                   class="btn btn-warning" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('berkas-persyaratan.destroy', $item->berkas_id) }}" 
                      method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="btn btn-danger" 
                            title="Hapus"
                            onclick="return confirm('Yakin hapus berkas ini?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
                @endif
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="@isset($isAllView) 8 @else 5 @endisset" class="text-center py-4">
            <div class="text-muted">
                <i class="fas fa-file-alt fa-3x mb-3"></i>
                <h5>
                    @isset($isAllView)
                        @if(request()->anyFilled(['valid', 'permohonan_id']))
                            Berkas tidak ditemukan dengan filter yang dipilih
                        @else
                            Belum ada data berkas persyaratan
                        @endif
                    @else
                        Belum ada berkas persyaratan
                    @endisset
                </h5>
                <p>
                    @isset($isAllView)
                        @if(request()->anyFilled(['valid', 'permohonan_id']))
                            Coba ubah filter atau reset filter
                        @else
                            Mulai dengan mengupload berkas pertama
                        @endif
                    @else
                        Belum ada berkas yang diupload untuk permohonan ini
                    @endisset
                </p>
                @isset($isAllView)
                    @if(request()->anyFilled(['valid', 'permohonan_id']))
                        <a href="{{ route('berkas-persyaratan.index') }}" class="btn btn-primary">
                            <i class="fas fa-refresh me-2"></i>Reset Filter
                        </a>
                    @endif
                @else
                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                        <a href="{{ route('berkas-persyaratan.create', $permohonan->permohonan_id) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Tambah Berkas Pertama
                        </a>
                    @endif
                @endisset
            </div>
        </td>
    </tr>
    @endforelse
</tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <div class="text-muted">
                    <i class="fas fa-file-alt fa-3x mb-3"></i>
                    <h5>
                        @isset($isAllView)
                            @if(request()->anyFilled(['valid', 'permohonan_id']))
                                Berkas tidak ditemukan dengan filter yang dipilih
                            @else
                                Belum ada data berkas persyaratan
                            @endif
                        @else
                            Belum ada berkas persyaratan
                        @endisset
                    </h5>
                    <p>
                        @isset($isAllView)
                            @if(request()->anyFilled(['valid', 'permohonan_id']))
                                Coba ubah filter atau reset filter
                            @else
                                Mulai dengan mengupload berkas pertama
                            @endif
                        @else
                            Belum ada berkas yang diupload untuk permohonan ini
                        @endisset
                    </p>
                    @isset($isAllView)
                        @if(request()->anyFilled(['valid', 'permohonan_id']))
                            <a href="{{ route('berkas-persyaratan.index') }}" class="btn btn-primary">
                                <i class="fas fa-refresh me-2"></i>Reset Filter
                            </a>
                        @endif
                    @else
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                            <a href="{{ route('berkas-persyaratan.create', $permohonan->permohonan_id) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Berkas Pertama
                            </a>
                        @endif
                    @endisset
                </div>
            </div>
            @endif

            <!-- Pagination hanya untuk semua berkas -->
            @if(isset($isAllView) && $berkas->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
                    <small class="text-muted">
                        Menampilkan {{ $berkas->firstItem() ?? 0 }} - {{ $berkas->lastItem() ?? 0 }} 
                        dari {{ $berkas->total() }} berkas
                    </small>
                </div>
                <div>
                    {{ $berkas->links('pagination::bootstrap-5') }}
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
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Confirm delete
        const deleteForms = document.querySelectorAll('form[action*="berkas-persyaratan.destroy"]');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Yakin ingin menghapus berkas ini?')) {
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