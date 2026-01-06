@extends('layouts.admin.app')

@section('title', 'Riwayat Status - ' . ($permohonan->nomor_pemohonan ?? 'Tidak Ditemukan'))

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item active">Riwayat Status</li>
@endsection

@section('page-title', 'Riwayat Status Permohonan')
@section('page-description', 'Timeline perkembangan permohonan ' . ($permohonan->nomor_pemohonan ?? 'Tidak Ditemukan'))

@section('page-actions')
    @if($permohonan)
        <div class="d-flex gap-2">
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                <a href="{{ route('riwayat-status.create', $permohonan->permohonan_id) }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Riwayat
                </a>
            @endif
            <a href="{{ route('permohonan-surat.show', $permohonan->permohonan_id) }}" class="btn btn-outline-primary">
                <i class="fas fa-file-alt me-2"></i>Detail Permohonan
            </a>
        </div>
    @else
        <a href="{{ route('permohonan-surat.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Permohonan
        </a>
    @endif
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

    @if(!$permohonan)
        <div class="alert alert-danger">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                <div>
                    <h4 class="alert-heading">Permohonan Tidak Ditemukan</h4>
                    <p class="mb-3">Permohonan yang Anda cari tidak ditemukan atau telah dihapus.</p>
                    <a href="{{ route('permohonan-surat.index') }}" class="btn btn-outline-danger">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Permohonan
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Info Permohonan -->
        <div class="card border-0 shadow mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Permohonan
                    </h5>
                    <span class="badge bg-light text-dark">
                        No: {{ $permohonan->nomor_pemohonan }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <strong>Pemohon:</strong><br>
                        <span class="text-primary">{{ $permohonan->pemohon->nama ?? 'N/A' }}</span>
                    </div>
                    <div class="col-md-3 mb-3">
                        <strong>Jenis Surat:</strong><br>
                        {{ $permohonan->jenisSurat->nama_jenis ?? 'N/A' }}
                    </div>
                    <div class="col-md-3 mb-3">
                        <strong>Tanggal Pengajuan:</strong><br>
                        {{ $permohonan->tanggal_pengajuan->format('d/m/Y') }}
                    </div>
                    <div class="col-md-3 mb-3">
                        <strong>Status Saat Ini:</strong><br>
                        @php
                            $statusInfo = $permohonan->status_label;
                        @endphp
                        <span class="badge bg-{{ $statusInfo['class'] }}">
                            {{ $statusInfo['text'] }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline Riwayat -->
        <div class="card border-0 shadow">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-stream me-2"></i>Timeline Perkembangan
                    <span class="badge bg-primary ms-2">{{ count($riwayat) }} Riwayat</span>
                </h5>
            </div>
            <div class="card-body">
                @if (count($riwayat) > 0)
                    <div class="timeline-container">
                        @foreach ($riwayat as $index => $item)
                            <div class="timeline-item {{ $index == 0 ? 'latest' : '' }}">
                                <div class="timeline-marker 
                                    {{ $item->status == 'selesai' ? 'bg-success' : '' }}
                                    {{ $item->status == 'ditolak' ? 'bg-danger' : '' }}
                                    {{ $item->status == 'diproses' ? 'bg-primary' : '' }}
                                    {{ $item->status == 'pending' ? 'bg-warning' : '' }}">
                                    @if ($index == 0)
                                        <i class="fas fa-star"></i>
                                    @endif
                                </div>
                                
                                <div class="timeline-content">
                                    <div class="timeline-header">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">
                                                <strong>{{ ucfirst($item->status) }}</strong>
                                                @if ($index == 0)
                                                    <span class="badge bg-info ms-2">Terbaru</span>
                                                @endif
                                            </h6>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                        type="button" data-bs-toggle="dropdown" 
                                                        aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" 
                                                           href="{{ route('riwayat-status.show', $item->riwayat_id) }}">
                                                            <i class="fas fa-eye me-2"></i>Detail
                                                        </a>
                                                    </li>
                                                    @if (auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                                                    <li>
                                                        <a class="dropdown-item" 
                                                           href="{{ route('riwayat-status.edit', $item->riwayat_id) }}">
                                                            <i class="fas fa-edit me-2"></i>Edit
                                                        </a>
                                                    </li>
                                                    @endif
                                                    @if (auth()->user()->isSuperAdmin())
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <button type="button" 
                                                                class="dropdown-item text-danger" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#deleteModal{{ $item->riwayat_id }}">
                                                            <i class="fas fa-trash me-2"></i>Hapus
                                                        </button>
                                                    </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $item->waktu->format('d M Y, H:i') }}
                                        </small>
                                    </div>
                                    
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-2">
                                                    <i class="fas fa-user-check me-2 text-primary"></i>
                                                    <strong>Petugas:</strong> {{ $item->petugas->nama ?? 'N/A' }}
                                                </p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-2">
                                                    <i class="fas fa-calendar me-2 text-primary"></i>
                                                    <strong>Waktu:</strong> {{ $item->waktu->format('d F Y, H:i') }}
                                                </p>
                                            </div>
                                        </div>

                                        @if ($item->keterangan)
                                            <div class="mt-2 p-3 bg-light rounded">
                                                <i class="fas fa-comment-dots me-2"></i>
                                                <strong>Keterangan:</strong>
                                                <p class="mb-0 mt-1">{{ $item->keterangan }}</p>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="timeline-footer">
                                        <small class="text-muted">
                                            <i class="fas fa-history me-1"></i>
                                            {{ $item->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Modal untuk setiap riwayat -->
                            @if(auth()->user()->isSuperAdmin())
                                <div class="modal fade" id="deleteModal{{ $item->riwayat_id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $item->riwayat_id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-danger" id="deleteModalLabel{{ $item->riwayat_id }}">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="alert alert-danger">
                                                    <h6 class="alert-heading">Hapus Riwayat Status?</h6>
                                                    <p>Apakah Anda yakin ingin menghapus riwayat status ini?</p>
                                                    <ul class="mb-3">
                                                        <li><strong>Status:</strong> {{ ucfirst($item->status) }}</li>
                                                        <li><strong>Waktu:</strong> {{ $item->waktu->format('d/m/Y H:i') }}</li>
                                                        <li><strong>Petugas:</strong> {{ $item->petugas->nama ?? 'N/A' }}</li>
                                                        <li><strong>Keterangan:</strong> {{ Str::limit($item->keterangan, 100) ?: '-' }}</li>
                                                    </ul>
                                                    <p class="mb-0 text-danger">
                                                        <i class="fas fa-exclamation-circle me-1"></i>
                                                        <strong>Aksi ini tidak dapat dibatalkan!</strong>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <form action="{{ route('riwayat-status.destroy', $item->riwayat_id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-trash me-2"></i>Ya, Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Belum ada riwayat status</h4>
                        <p class="text-muted mb-4">
                            Riwayat status akan muncul setelah permohonan diproses.
                        </p>
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                            <a href="{{ route('riwayat-status.create', $permohonan->permohonan_id) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Riwayat Pertama
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Form Update Status (Hanya untuk Admin/Petugas) -->
        @if (auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
            <div class="card border-0 shadow mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Update Status Permohonan
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('permohonan-surat.update-status', $permohonan->permohonan_id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status Baru</label>
                                <select class="form-select" name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="pending" {{ $permohonan->status == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="diproses" {{ $permohonan->status == 'diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>
                                    <option value="ditolak" {{ $permohonan->status == 'ditolak' ? 'selected' : '' }}>
                                        Ditolak
                                    </option>
                                    <option value="selesai" {{ $permohonan->status == 'selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Keterangan (Opsional)</label>
                                <textarea class="form-control" name="keterangan" rows="2"
                                    placeholder="Tambahkan keterangan perubahan status..."></textarea>
                                <div class="form-text text-muted">
                                    Berikan penjelasan mengenai perubahan status ini
                                </div>
                            </div>
                            <div class="col-md-2 mb-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save me-2"></i>Simpan
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Anda login sebagai: <strong>{{ auth()->user()->name }}</strong>
                            </small>
                            <a href="{{ route('permohonan-surat.show', $permohonan->permohonan_id) }}"
                                class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endif
@endsection

@push('styles')
<style>
    .timeline-container {
        position: relative;
        padding-left: 40px;
    }

    .timeline-container::before {
        content: '';
        position: absolute;
        left: 19px;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #dee2e6;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
    }

    .timeline-item.latest .timeline-marker {
        transform: scale(1.2);
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.2);
    }

    .timeline-marker {
        position: absolute;
        left: -32px;
        top: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: #6c757d;
        border: 3px solid #fff;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 8px;
    }

    .timeline-content {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .timeline-content:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .timeline-header {
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }

    .timeline-footer {
        border-top: 1px solid #dee2e6;
        padding-top: 10px;
        margin-top: 15px;
    }

    .badge {
        font-size: 0.75em;
        padding: 0.4em 0.8em;
    }

    .dropdown-toggle::after {
        display: none;
    }

    .dropdown-menu {
        min-width: 150px;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi timeline items
        const timelineItems = document.querySelectorAll('.timeline-item');
        timelineItems.forEach((item, index) => {
            item.style.opacity = '0';
            setTimeout(() => {
                item.style.transition = 'opacity 0.5s ease';
                item.style.opacity = '1';
            }, index * 200);
        });

        // Confirm update status
        const updateForm = document.querySelector('form[action*="update-status"]');
        if (updateForm) {
            updateForm.addEventListener('submit', function(e) {
                const statusSelect = this.querySelector('select[name="status"]');
                const statusText = statusSelect.options[statusSelect.selectedIndex].text;
                
                if (!confirm(`Yakin mengubah status menjadi "${statusText}"?`)) {
                    e.preventDefault();
                }
            });
        }

        // Confirm delete
        const deleteForms = document.querySelectorAll('form[action*="riwayat-status.destroy"]');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Yakin ingin menghapus riwayat status ini?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endpush