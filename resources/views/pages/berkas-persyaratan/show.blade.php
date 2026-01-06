@extends('layouts.admin.app')

@section('title', 'Detail Berkas - ' . $berkas->nama_berkas)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item"><a href="{{ route('berkas-persyaratan.index', $berkas->permohonan_id) }}">Berkas Persyaratan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('page-title', 'Detail Berkas Persyaratan')
@section('page-description', 'Informasi lengkap berkas ' . $berkas->nama_berkas)

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('berkas-persyaratan.index', $berkas->permohonan_id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
        <a href="{{ route('berkas-persyaratan.edit', $berkas->berkas_id) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        @endif
    </div>
@endsection

@section('content')
    <div class="row">
        <!-- Detail Berkas -->
        <div class="col-lg-8">
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>Detail Berkas
                        </h5>
                        <span class="badge bg-light text-dark">
                            ID: {{ $berkas->berkas_id }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Header Info -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h3 class="text-primary">{{ $berkas->nama_berkas }}</h3>
                            <p class="text-muted">
                                <i class="fas fa-calendar me-2"></i>
                                Diupload: {{ $berkas->created_at->format('d F Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>ID Berkas:</strong><br>
                                <span class="text-primary">{{ $berkas->berkas_id }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Status Validasi:</strong><br>
                                @if($berkas->valid)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Valid
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i>Pending
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Terakhir Diupdate:</strong><br>
                                {{ $berkas->updated_at->format('d/m/Y H:i') }}
                                <small class="text-muted">({{ $berkas->updated_at->diffForHumans() }})</small>
                            </div>
                        </div>
                    </div>

                   <!-- File Preview -->
<div class="mt-4">
    <h6 class="text-muted mb-3">
        <i class="fas fa-eye me-2"></i>Dokumen Berkas:
        <span class="badge bg-primary">{{ $mediaFiles->count() }} file</span>
    </h6>
    
    @if($mediaFiles->count() > 0)
        <div class="row g-3">
            @foreach($mediaFiles as $file)
                @php
                    // Cek apakah file ada di storage
                    $filePath = 'uploads/berkas_persyaratan/' . $file->file_name;
                    $storagePath = storage_path('app/public/' . $filePath);
                    $fileExists = file_exists($storagePath);
                    
                    // Generate URL yang benar
                    $fileUrl = $fileExists ? asset('storage/' . $filePath) : '#';
                @endphp
                
                <div class="col-md-6 col-lg-4">
                    <div class="card border">
                        <div class="card-body text-center">
                            @if($fileExists && str_contains($file->mime_type, 'image'))
                                <img src="{{ $fileUrl }}"
                                     alt="{{ $file->caption }}"
                                     class="img-fluid rounded mb-2"
                                     style="height: 150px; object-fit: cover;"
                                     onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTUwIiBoZWlnaHQ9IjE1MCIgdmlld0JveD0iMCAwIDE1MCAxNTAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxNTAiIGhlaWdodD0iMTUwIiByeD0iNCIgZmlsbD0iI0YzRjRGNiIvPgo8cGF0aCBkPSJNNzUgNDVDOTYuMzA0NiA0NSAxMTQgNjIuNjk1NCAxMTQgODRDMTE0IDEwNS4zMDQgOTYuMzA0NiAxMjMgNzUgMTIzQzUzLjY5NTQgMTIzIDM2IDEwNS4zMDQgMzYgODRDMzYgNjIuNjk1NCA1My42OTU0IDQ1IDc1IDQ1WiIgc3Ryb2tlPSIjRDVENkRCIiBzdHJva2Utd2lkdGg9IjIiLz4KPC9zdmc+Cg==';">
                            @elseif(str_contains($file->mime_type, 'pdf'))
                                <i class="fas fa-file-pdf fa-4x text-danger mb-2"></i>
                            @else
                                <i class="fas fa-file fa-4x text-secondary mb-2"></i>
                            @endif
                            
                            <p class="small text-truncate mb-1">{{ $file->caption }}</p>
                            <div class="d-flex justify-content-center gap-2">
                                @if($fileExists)
                                    <a href="{{ $fileUrl }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ $fileUrl }}"
                                       download="{{ $file->file_name }}"
                                       class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-outline-danger" disabled>
                                        <i class="fas fa-exclamation-triangle"></i> File Hilang
                                    </button>
                                @endif
                            </div>
                            <small class="text-muted d-block mt-1">
                                {{ strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION)) }} • 
                                @if($fileExists)
                                    {{ round(filesize($storagePath) / 1024, 2) }} KB
                                @else
                                    File tidak ditemukan
                                @endif
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Belum ada file yang diupload untuk berkas ini
        </div>
    @endif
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
                        <i class="fas fa-info-circle me-2"></i>Informasi Permohonan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>No. Permohonan:</strong><br>
                        <span class="text-primary">{{ $berkas->permohonan->nomor_pemohonan }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Pemohon:</strong><br>
                        {{ $berkas->permohonan->pemohon->nama ?? 'N/A' }}
                    </div>
                    
                    <div class="mb-3">
                        <strong>Jenis Surat:</strong><br>
                        {{ $berkas->permohonan->jenisSurat->nama_jenis ?? 'N/A' }}
                    </div>
                    
                    <div class="mb-3">
                        <strong>Tanggal Pengajuan:</strong><br>
                        {{ $berkas->permohonan->tanggal_pengajuan->format('d/m/Y') }}
                    </div>

                    <div class="mb-3">
                        <strong>Status Permohonan:</strong><br>
                        @php
                            $statusInfo = $berkas->permohonan->status_label;
                        @endphp
                        <span class="badge bg-{{ $statusInfo['class'] }}">
                            {{ $statusInfo['text'] }}
                        </span>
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
                        <!-- Download All Button -->
                        @if($mediaFiles->count() > 0)
                            <button type="button" class="btn btn-success" id="downloadAllBtn">
                                <i class="fas fa-download me-2"></i>Download Semua File
                            </button>

                            <!-- View First File Button -->
                            @if($mediaFiles->first())
                                <a href="{{ Storage::url('uploads/berkas_persyaratan/' . $mediaFiles->first()->file_name) }}"
                                   target="_blank"
                                   class="btn btn-primary">
                                    <i class="fas fa-external-link-alt me-2"></i>Lihat File Pertama
                                </a>
                            @endif
                        @endif

                        <!-- Validation Toggle -->
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                            <form action="{{ route('berkas-persyaratan.update-validasi', $berkas->berkas_id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="valid" value="{{ $berkas->valid ? '0' : '1' }}">
                                <button type="submit" class="btn btn-{{ $berkas->valid ? 'warning' : 'success' }}">
                                    <i class="fas fa-{{ $berkas->valid ? 'times' : 'check' }} me-2"></i>
                                    {{ $berkas->valid ? 'Batalkan Validasi' : 'Tandai Valid' }}
                                </button>
                            </form>
                        @endif

                        <!-- Delete Button (Admin/Petugas only) -->
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                            <button type="button"
                                    class="btn btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-2"></i>Hapus Berkas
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
                                <strong>ID Berkas:</strong>
                            </p>
                            <p class="small mb-1">
                                <strong>ID Permohonan:</strong>
                            </p>
                            <p class="small mb-0">
                                <strong>Dibuat:</strong>
                            </p>
                        </div>
                        <div class="col-6 text-end">
                            <p class="small mb-1">{{ $berkas->berkas_id }}</p>
                            <p class="small mb-1">{{ $berkas->permohonan_id }}</p>
                            <p class="small mb-0">{{ $berkas->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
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
                        <h6 class="alert-heading">Hapus Berkas?</h6>
                        <p>Apakah Anda yakin ingin menghapus berkas ini?</p>
                        <ul class="mb-3">
                            <li><strong>Nama:</strong> {{ $berkas->nama_berkas }}</li>
                            <li><strong>File:</strong> {{ $mediaFiles->count() }} dokumen</li>
                            <li><strong>Status:</strong> {{ $berkas->valid ? 'Valid' : 'Pending' }}</li>
                            <li><strong>Dibuat:</strong> {{ $berkas->created_at->format('d M Y H:i') }}</li>
                        </ul>
                        <p class="mb-0 text-danger">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            <strong>Perhatian:</strong> Semua file akan dihapus permanen dari sistem.
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <form action="{{ route('berkas-persyaratan.destroy', $berkas->berkas_id) }}" method="POST">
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
@endsection

@push('styles')
<style>
    .image-preview-container {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        background: #f8f9fa;
        padding: 15px;
        margin-bottom: 15px;
    }

    .preview-image {
        max-width: 100%;
        height: auto;
        transition: transform 0.3s ease;
        cursor: zoom-in;
    }

    .preview-image.zoomed {
        cursor: zoom-out;
    }

    .file-icon-display {
        transition: transform 0.3s;
    }

    .file-icon-display:hover {
        transform: scale(1.05);
    }

    .badge {
        font-size: 0.85em;
        padding: 0.5em 1em;
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Download all files
        const downloadAllBtn = document.getElementById('downloadAllBtn');
        if (downloadAllBtn) {
            downloadAllBtn.addEventListener('click', function() {
                @foreach($mediaFiles as $file)
                    setTimeout(function() {
                        const link = document.createElement('a');
                        link.href = "{{ Storage::url('uploads/berkas_persyaratan/' . $file->file_name) }}";
                        link.download = "{{ $file->file_name }}";
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }, {{ $loop->index * 500 }});
                @endforeach
                
                alert('Semua file akan didownload. Silahkan periksa folder downloads Anda.');
            });
        }

        // Konfirmasi validasi
        const validateForm = document.querySelector('form[action*="update-validasi"]');
        if (validateForm) {
            validateForm.addEventListener('submit', function(e) {
                const action = this.querySelector('input[name="valid"]').value == '1' ? 'validasi' : 'batalkan validasi';
                if (!confirm(`Yakin ingin ${action} berkas ini?`)) {
                    e.preventDefault();
                }
            });
        }
    });
</script>
@endpush