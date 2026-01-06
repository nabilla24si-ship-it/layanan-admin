@extends('layouts.admin.app')

@section('title', 'Tambah Berkas Persyaratan')

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item"><a href="{{ route('berkas-persyaratan.index', $permohonan->permohonan_id) }}">Berkas Persyaratan</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('page-title', 'Tambah Berkas Persyaratan')
@section('page-description', 'Upload berkas persyaratan untuk permohonan ' . $permohonan->nomor_pemohonan)

@section('page-actions')
    <a href="{{ route('berkas-persyaratan.index', $permohonan->permohonan_id) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-file-upload me-2"></i>Tambah Berkas Persyaratan
                    </h5>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <div>
                                    <h6 class="mb-1">Terjadi kesalahan!</h6>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Info Permohonan -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-2"></i>
                            <div>
                                <h6 class="alert-heading mb-2">Informasi Permohonan</h6>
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
                    </div>

                    <form action="{{ route('berkas-persyaratan.store', $permohonan->permohonan_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                            <input type="text" name="nama_berkas" 
                                   class="form-control @error('nama_berkas') is-invalid @enderror"
                                   value="{{ old('nama_berkas') }}" 
                                   placeholder="Contoh: KTP, Kartu Keluarga, Surat Pengantar RT"
                                   required>
                            <div class="form-text text-muted">
                                Berikan nama yang jelas untuk berkas ini
                            </div>
                            @error('nama_berkas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- INPUT MULTIPLE FILE UPLOAD --}}
                        <div class="mb-4">
                            <label for="foto_berita_acara" class="form-label fw-medium">
                                <i class="fas fa-file-multiple me-1"></i>Upload Berkas / Dokumen
                            </label>
                            <input type="file" class="form-control @error('foto_berita_acara.*') is-invalid @enderror"
                                   id="foto_berita_acara" name="foto_berita_acara[]" multiple
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.webp">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Upload berkas atau dokumen pendukung. Bisa multiple files. Maksimal 5MB per file.
                            </div>
                            @error('foto_berita_acara.*')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror

                            {{-- File Preview Area --}}
                            <div id="filePreview" class="mt-3 d-none">
                                <div class="border rounded p-3">
                                    <h6 class="mb-3">Preview File:</h6>
                                    <div id="previewContainer" class="row">
                                        {{-- Preview akan muncul di sini --}}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Syarat dari Jenis Surat -->
                        @if($permohonan->jenisSurat && count($permohonan->jenisSurat->syarat_list) > 0)
                        <div class="mb-4">
                            <label class="form-label">Syarat yang Dibutuhkan:</label>
                            <div class="alert alert-light">
                                <ul class="mb-0">
                                    @foreach($permohonan->jenisSurat->syarat_list as $syarat)
                                        <li>{{ $syarat }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        @endif

                        <!-- Warning Alert -->
                        <div class="alert alert-warning mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <div>
                                    <strong>Perhatian:</strong>
                                    <p class="mb-0 small">
                                        Pastikan file yang diupload sesuai dengan persyaratan.
                                        File yang sudah diupload dapat diedit atau dihapus.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-upload me-2"></i> Upload Berkas
                            </button>
                            <a href="{{ route('berkas-persyaratan.index', $permohonan->permohonan_id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Card Footer -->
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="fas fa-user me-1"></i>
                        Anda login sebagai: <strong>{{ auth()->user()->name }}</strong>
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('foto_berita_acara');
    const previewContainer = document.getElementById('previewContainer');
    const filePreview = document.getElementById('filePreview');

    fileInput.addEventListener('change', function(e) {
        const files = e.target.files;
        previewContainer.innerHTML = '';

        if (files.length > 0) {
            filePreview.classList.remove('d-none');

            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();

                reader.onload = function(e) {
                    const col = document.createElement('div');
                    col.className = 'col-md-3 mb-3';

                    const card = document.createElement('div');
                    card.className = 'card border';

                    const cardBody = document.createElement('div');
                    cardBody.className = 'card-body p-2 text-center';

                    if (file.type.startsWith('image/')) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'img-thumbnail mb-2';
                        img.style = 'height: 100px; object-fit: cover;';
                        cardBody.appendChild(img);
                    } else if (file.type === 'application/pdf') {
                        const icon = document.createElement('i');
                        icon.className = 'fas fa-file-pdf';
                        icon.style = 'font-size: 48px; color: #e74c3c;';
                        cardBody.appendChild(icon);
                    } else {
                        const icon = document.createElement('i');
                        icon.className = 'fas fa-file-document';
                        icon.style = 'font-size: 48px; color: #6c757d;';
                        cardBody.appendChild(icon);
                    }

                    const fileName = document.createElement('p');
                    fileName.className = 'small mt-2 text-truncate';
                    fileName.textContent = file.name;
                    cardBody.appendChild(fileName);

                    const fileSize = document.createElement('small');
                    fileSize.className = 'text-muted';
                    fileSize.textContent = formatFileSize(file.size);
                    cardBody.appendChild(fileSize);

                    card.appendChild(cardBody);
                    col.appendChild(card);
                    previewContainer.appendChild(col);
                }

                reader.readAsDataURL(file);
            }
        } else {
            filePreview.classList.add('d-none');
        }
    });

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
});
</script>
@endpush