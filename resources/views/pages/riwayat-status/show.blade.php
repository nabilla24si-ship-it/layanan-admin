@extends('layouts.admin.app')

@section('title', 'Detail Riwayat Status - ' . $riwayat->riwayat_id)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item"><a href="{{ route('riwayat-status.index', $riwayat->permohonan_id) }}">Riwayat Status</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('page-title', 'Detail Riwayat Status')
@section('page-description', 'Informasi lengkap riwayat status')

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('riwayat-status.index', $riwayat->permohonan_id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
        <a href="{{ route('riwayat-status.edit', $riwayat->riwayat_id) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        @endif
    </div>
@endsection

@section('content')
    <div class="row">
        <!-- Detail Riwayat -->
        <div class="col-lg-8">
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>Detail Riwayat Status
                        </h5>
                        <span class="badge bg-light text-dark">
                            ID: {{ $riwayat->riwayat_id }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Status Badge -->
                    <div class="row mb-4">
                        <div class="col-12">
                            @php
                                $statusInfo = $riwayat->status_label;
                            @endphp
                            <h3 class="mb-3">
                                Status: 
                                <span class="badge bg-{{ $statusInfo['class'] }} fs-5 py-2 px-3">
                                    {{ $statusInfo['text'] }}
                                </span>
                            </h3>
                            <p class="text-muted">
                                <i class="fas fa-clock me-2"></i>
                                Waktu: {{ $riwayat->waktu->format('d F Y, H:i:s') }}
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>ID Riwayat:</strong><br>
                                <span class="text-primary">{{ $riwayat->riwayat_id }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Petugas:</strong><br>
                                <div class="d-flex align-items-center mt-1">
                                    <div class="avatar-sm me-2">
                                        <div class="avatar-initial bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 32px; height: 32px;">
                                            {{ strtoupper(substr($riwayat->petugas->nama ?? '?', 0, 1)) }}
                                        </div>
                                    </div>
                                    <div>
                                        {{ $riwayat->petugas->nama ?? 'N/A' }}
                                        <br>
                                        <small class="text-muted">ID: {{ $riwayat->petugas_warga_id }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Waktu Status:</strong><br>
                                {{ $riwayat->waktu->format('d/m/Y H:i') }}
                            </div>
                            
                            <div class="mb-3">
                                <strong>Dibuat:</strong><br>
                                {{ $riwayat->created_at->format('d/m/Y H:i') }}
                                <small class="text-muted">({{ $riwayat->created_at->diffForHumans() }})</small>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan -->
                    @if($riwayat->keterangan)
                    <div class="mt-4">
                        <h6 class="text-muted mb-2">
                            <i class="fas fa-comment-dots me-2"></i>Keterangan:
                        </h6>
                        <div class="alert alert-light">
                            <p class="mb-0">{{ $riwayat->keterangan }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Activity Log -->
                    @if($riwayat->created_at != $riwayat->updated_at)
                    <div class="mt-4">
                        <div class="alert alert-info">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-2"></i>
                                <div>
                                    <strong>Riwayat Perubahan:</strong>
                                    <p class="mb-0">
                                        Riwayat ini terakhir diubah pada {{ $riwayat->updated_at->format('d/m/Y H:i') }}
                                        ({{ $riwayat->updated_at->diffForHumans() }})
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Timeline Context -->
            <div class="card border-0 shadow">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-stream me-2"></i>Posisi dalam Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline-mini">
                        @php
                            $allRiwayat = App\Models\RiwayatStatusSurat::where('permohonan_id', $riwayat->permohonan_id)
                                ->orderBy('waktu', 'asc')
                                ->get();
                        @endphp

                        @foreach($allRiwayat as $index => $item)
                            <div class="timeline-item-mini {{ $item->riwayat_id == $riwayat->riwayat_id ? 'active' : '' }}">
                                <div class="timeline-marker-mini
                                    {{ $item->riwayat_id == $riwayat->riwayat_id ? 'bg-primary' : 'bg-secondary' }}">
                                    {{ $index + 1 }}
                                </div>
                                <div class="timeline-content-mini">
                                    <p class="small mb-1">
                                        <strong>{{ ucfirst($item->status) }}</strong>
                                        @if($item->riwayat_id == $riwayat->riwayat_id)
                                            <span class="badge bg-primary">Saat Ini</span>
                                        @endif
                                    </p>
                                    <p class="small text-muted mb-0">
                                        {{ $item->waktu->format('d M H:i') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Permohonan & Actions -->
        <div class="col-lg-4">
            <!-- Informasi Permohonan -->
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Informasi Permohonan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>No. Permohonan:</strong><br>
                        <span class="text-primary">{{ $permohonan->nomor_pemohonan }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Pemohon:</strong><br>
                        {{ $permohonan->pemohon->nama ?? 'N/A' }}
                    </div>
                    
                    <div class="mb-3">
                        <strong>Jenis Surat:</strong><br>
                        {{ $permohonan->jenisSurat->nama_jenis ?? 'N/A' }}
                    </div>
                    
                    <div class="mb-3">
                        <strong>Status Saat Ini:</strong><br>
                        @php
                            $currentStatus = $permohonan->status_label;
                        @endphp
                        <span class="badge bg-{{ $currentStatus['class'] }}">
                            {{ $currentStatus['text'] }}
                        </span>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-4">
                        <h6 class="text-muted mb-2">Progress Permohonan:</h6>
                        <div class="progress" style="height: 10px;">
                            @php
                                $statusOrder = ['pending' => 25, 'diproses' => 50, 'ditolak' => 75, 'selesai' => 100];
                                $progress = $statusOrder[$permohonan->status] ?? 25;
                            @endphp
                            <div class="progress-bar bg-success"
                                 role="progressbar"
                                 style="width: {{ $progress }}%;"
                                 aria-valuenow="{{ $progress }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span class="small text-muted">Pending</span>
                            <span class="small text-muted">Selesai</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Aksi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <!-- Lihat Timeline Lengkap -->
                        <a href="{{ route('riwayat-status.index', $riwayat->permohonan_id) }}"
                           class="btn btn-info">
                            <i class="fas fa-stream me-2"></i>Lihat Timeline Lengkap
                        </a>

                        <!-- Lihat Detail Permohonan -->
                        <a href="{{ route('permohonan-surat.show', $riwayat->permohonan_id) }}"
                           class="btn btn-primary">
                            <i class="fas fa-external-link-alt me-2"></i>Lihat Detail Permohonan
                        </a>

                        <!-- Delete Button (Super Admin only) -->
                        @if(auth()->user()->isSuperAdmin())
                            <button type="button"
                                    class="btn btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-2"></i>Hapus Riwayat
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Metadata -->
            <div class="card border-0 shadow">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-database me-2"></i>Metadata
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <p class="small mb-1">
                                <strong>ID Petugas:</strong>
                            </p>
                            <p class="small mb-1">
                                <strong>ID Permohonan:</strong>
                            </p>
                            <p class="small mb-0">
                                <strong>Dibuat:</strong>
                            </p>
                        </div>
                        <div class="col-6 text-end">
                            <p class="small mb-1">{{ $riwayat->petugas_warga_id }}</p>
                            <p class="small mb-1">{{ $riwayat->permohonan_id }}</p>
                            <p class="small mb-0">{{ $riwayat->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <hr class="my-2">
                    <div class="row">
                        <div class="col-12">
                            <p class="small mb-0 text-muted">
                                <i class="fas fa-code me-1"></i>
                                Data ID: {{ $riwayat->riwayat_id }} |
                                Diupdate: {{ $riwayat->updated_at->format('d/m/Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal (Super Admin only) -->
    @if(auth()->user()->isSuperAdmin())
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="deleteModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Hapus Riwayat Status?</h6>
                        <p>Apakah Anda yakin ingin menghapus riwayat status ini?</p>
                        <ul class="mb-3">
                            <li><strong>Status:</strong> {{ ucfirst($riwayat->status) }}</li>
                            <li><strong>Waktu:</strong> {{ $riwayat->waktu->format('d/m/Y H:i') }}</li>
                            <li><strong>Petugas:</strong> {{ $riwayat->petugas->nama ?? 'N/A' }}</li>
                        </ul>
                        <p class="mb-0 text-danger">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            <strong>Aksi ini tidak dapat dibatalkan!</strong>
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <form action="{{ route('riwayat-status.destroy', $riwayat->riwayat_id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Ya, Hapus Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection

@push('styles')
<style>
    .timeline-mini {
        position: relative;
        padding-left: 40px;
    }

    .timeline-mini::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #dee2e6;
    }

    .timeline-item-mini {
        position: relative;
        margin-bottom: 15px;
    }

    .timeline-item-mini.active .timeline-content-mini {
        background-color: #e7f1ff;
        border-color: #0d6efd;
        transform: scale(1.02);
    }

    .timeline-marker-mini {
        position: absolute;
        left: -33px;
        top: 0;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color: #6c757d;
        border: 3px solid #fff;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 12px;
        font-weight: bold;
    }

    .timeline-content-mini {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .avatar-initial {
        font-weight: 600;
        font-size: 14px;
    }

    .progress {
        border-radius: 5px;
        overflow: hidden;
    }

    .progress-bar {
        transition: width 1s ease-in-out;
    }

    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.8em;
    }

    .alert-light {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        color: #495057;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate timeline items
        const timelineItems = document.querySelectorAll('.timeline-item-mini');
        timelineItems.forEach((item, index) => {
            item.style.opacity = '0';
            setTimeout(() => {
                item.style.transition = 'opacity 0.5s ease';
                item.style.opacity = '1';
            }, index * 200);
        });

        // Progress bar animation
        const progressBar = document.querySelector('.progress-bar');
        if (progressBar) {
            setTimeout(() => {
                const width = progressBar.style.width;
                progressBar.style.width = '0%';
                setTimeout(() => {
                    progressBar.style.transition = 'width 1.5s ease-in-out';
                    progressBar.style.width = width;
                }, 100);
            }, 500);
        }

        // Delete modal confirmation
        const deleteModal = document.getElementById('deleteModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function(e) {
                console.log('Delete modal opened');
            });
        }
    });
</script>
@endpush