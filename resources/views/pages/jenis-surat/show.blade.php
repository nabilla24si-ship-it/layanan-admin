@extends('layouts.admin.app')

@section('title', 'Detail Jenis Surat - ' . $surat->nama_jenis)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('jenis-surat.index') }}">Jenis Surat</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('page-title', 'Detail Jenis Surat')
@section('page-description', 'Informasi lengkap jenis surat')

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('jenis-surat.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <a href="{{ route('jenis-surat.edit', $surat->jenis_id) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <a href="{{ route('jenis-surat.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Tambah Baru
        </a>
    </div>
@endsection

@section('content')
    <div class="row">
        <!-- Kolom Kiri: Informasi Utama -->
        <div class="col-lg-8">
            <!-- Card Informasi Dasar -->
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>Informasi Dasar
                        </h5>
                        <div class="d-flex gap-2">
                            <span class="badge bg-light text-dark fs-6">
                                {{ $surat->kode }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Kode Jenis Surat</label>
                            <div class="fs-5 fw-semibold">
                                <i class="fas fa-hashtag me-2 text-primary"></i>
                                {{ $surat->kode }}
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Nama Jenis Surat</label>
                            <div class="fs-5 fw-semibold">
                                <i class="fas fa-file-signature me-2 text-primary"></i>
                                {{ $surat->nama_jenis }}
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Total Permohonan</label>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-chart-bar me-2 text-info"></i>
                                <div>
                                    <span class="fs-5 fw-semibold">{{ $surat->permohonans_count ?? $surat->permohonans->count() }}</span>
                                    <div class="text-muted small">
                                        permohonan dibuat
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Tanggal Dibuat</label>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-calendar-plus me-2 text-secondary"></i>
                                <div>
                                    <span class="fs-5 fw-semibold">{{ $surat->created_at->format('d/m/Y') }}</span>
                                    <div class="text-muted small">
                                        {{ $surat->created_at->format('H:i') }} WIB
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Syarat -->
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-list-check me-2"></i>Syarat-syarat
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        // Gunakan accessor dari model JenisSurat
                        $syarat_list = $surat->syarat_list ?? [];
                    @endphp
                    
                    @if(!empty($syarat_list) && count($syarat_list) > 0)
                        <div class="row">
                            @foreach($syarat_list as $index => $syarat_item)
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 bg-light">
                                    <div class="d-flex align-items-start">
                                        <span class="badge bg-primary rounded-circle me-3" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                            {{ $index + 1 }}
                                        </span>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $syarat_item }}</h6>
                                            <small class="text-muted">Dokumen yang diperlukan</small>
                                        </div>
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5>Tidak ada syarat khusus</h5>
                            <p class="text-muted">Jenis surat ini tidak memerlukan syarat tambahan</p>
                        </div>
                    @endif
                    
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Semua syarat harus dipenuhi untuk mengajukan permohonan
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Template & Statistik -->
        <div class="col-lg-4">
            <!-- Card Template File -->
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-upload me-2"></i>Template File
                        </h5>
                        @if($mediaFiles->count() > 0)
                        <span class="badge bg-light text-dark">
                            {{ $mediaFiles->count() }} file
                        </span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($mediaFiles->count() > 0)
                        <div class="row g-2">
                            @foreach($mediaFiles as $file)
                            <div class="col-12 mb-2">
                                <div class="border rounded p-2 bg-white">
                                    <div class="d-flex align-items-center">
                                        @if(str_contains($file->mime_type, 'image'))
                                            <i class="fas fa-file-image text-primary me-3" style="font-size: 24px;"></i>
                                        @elseif(str_contains($file->mime_type, 'pdf'))
                                            <i class="fas fa-file-pdf text-danger me-3" style="font-size: 24px;"></i>
                                        @elseif(str_contains($file->mime_type, 'word') || str_contains($file->mime_type, 'document'))
                                            <i class="fas fa-file-word text-primary me-3" style="font-size: 24px;"></i>
                                        @else
                                            <i class="fas fa-file text-secondary me-3" style="font-size: 24px;"></i>
                                        @endif
                                        
                                        <div class="flex-grow-1">
                                            <div class="fw-medium">{{ $file->caption ?? basename($file->file_url) }}</div>
                                            <small class="text-muted">
                                                @php
                                                    $extension = pathinfo($file->file_url, PATHINFO_EXTENSION);
                                                @endphp
                                                {{ $extension ? strtoupper($extension) : 'FILE' }}
                                            </small>
                                        </div>
                                        
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                    type="button" 
                                                    data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="{{ Storage::url($file->file_url) }}" target="_blank">
                                                        <i class="fas fa-eye me-2"></i>Lihat
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ Storage::url($file->file_url) }}" download>
                                                        <i class="fas fa-download me-2"></i>Unduh
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-file-upload fa-3x text-muted mb-3"></i>
                            <h5>Tidak ada template file</h5>
                            <p class="text-muted">Template file belum diupload</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card Informasi Tambahan -->
            <div class="card border-0 shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted">ID Jenis Surat</label>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-id-badge me-3 text-secondary"></i>
                            <span class="fs-5">#{{ $surat->jenis_id }}</span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted">Terakhir Diupdate</label>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-calendar-check me-3 text-secondary"></i>
                            <div>
                                <span class="fs-5">{{ $surat->updated_at->format('d/m/Y') }}</span>
                                <div class="text-muted small">
                                    {{ $surat->updated_at->format('H:i') }} WIB
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Data diperbarui {{ $surat->updated_at->diffForHumans() }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Cetak Detail
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="shareBtn">
                                <i class="fas fa-share-alt me-2"></i>Bagikan
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <form action="{{ route('jenis-surat.destroy', $surat->jenis_id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Yakin menghapus jenis surat ini?')">
                                    <i class="fas fa-trash me-2"></i>Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .badge.bg-light.text-dark {
        font-size: 1rem;
        padding: 0.5rem 1rem;
    }
    
    .form-label.text-muted {
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: #6c757d !important;
    }
    
    .fs-5 {
        font-size: 1.25rem !important;
    }
    
    .fs-6 {
        font-size: 1.1rem !important;
    }
    
    .border {
        border: 1px solid #dee2e6 !important;
    }
    
    .bg-light {
        background-color: #f8f9fa !important;
    }
    
    /* Hover effect for file items */
    .border.rounded.p-2.bg-white:hover {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: all 0.2s ease;
    }
    
    /* Print styles */
    @media print {
        .page-actions, .btn, .card-footer, .no-print {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        body {
            font-size: 12pt;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Share functionality
        const shareBtn = document.getElementById('shareBtn');
        if (shareBtn) {
            shareBtn.addEventListener('click', function() {
                if (navigator.share) {
                    navigator.share({
                        title: 'Detail Jenis Surat: {{ $surat->nama_jenis }}',
                        text: 'Lihat informasi lengkap {{ $surat->nama_jenis }} ({{ $surat->kode }})',
                        url: window.location.href
                    })
                    .then(() => console.log('Berhasil membagikan'))
                    .catch((error) => console.log('Error sharing:', error));
                } else {
                    // Fallback: Copy to clipboard
                    navigator.clipboard.writeText(window.location.href)
                        .then(() => {
                            alert('Link telah disalin ke clipboard!');
                        })
                        .catch(err => {
                            console.error('Gagal menyalin: ', err);
                        });
                }
            });
        }

        // Print functionality
        window.addEventListener('beforeprint', function() {
            document.body.classList.add('printing');
        });

        window.addEventListener('afterprint', function() {
            document.body.classList.remove('printing');
        });
    });
</script>
@endpush