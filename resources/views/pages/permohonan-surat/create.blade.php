@extends('layouts.admin.app')

@section('title', 'Tambah Permohonan Surat')

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('page-title', 'Tambah Permohonan Surat')
@section('page-description', 'Form untuk menambahkan permohonan surat baru')

@section('page-actions')
    <a href="{{ route('permohonan-surat.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Permohonan Surat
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

                    <form action="{{ route('permohonan-surat.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pemohon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" 
                                       value="{{ $warga->nama }} - {{ $warga->nik ?? 'NIK Tidak Tersedia' }}" 
                                       readonly>
                                <input type="hidden" name="pemohon_warga_id" value="{{ $warga->warga_id }}">
                                <div class="form-text text-muted">
                                    Data warga diambil dari profil Anda
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Surat <span class="text-danger">*</span></label>
                                <select name="jenis_id" 
                                        class="form-select @error('jenis_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Pilih Jenis Surat --</option>
                                    @foreach($jenisSurat as $jenis)
                                        <option value="{{ $jenis->jenis_id }}" {{ old('jenis_id') == $jenis->jenis_id ? 'selected' : '' }}>
                                            {{ $jenis->kode }} - {{ $jenis->nama_jenis }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-muted">
                                    Pilih jenis surat yang diminta
                                </div>
                                @error('jenis_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan" 
                                      class="form-control @error('catatan') is-invalid @enderror" 
                                      rows="3"
                                      placeholder="Masukkan catatan tambahan...">{{ old('catatan') }}</textarea>
                            <div class="form-text text-muted">
                                Catatan tambahan mengenai permohonan ini
                            </div>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- INPUT MULTIPLE FILE UPLOAD --}}
                        <div class="mb-4">
                            <label for="foto_dokumen" class="form-label fw-medium">
                                <i class="fas fa-file-multiple me-1"></i>Dokumen Pendukung (Opsional)
                            </label>
                            <input type="file" class="form-control @error('foto_dokumen.*') is-invalid @enderror"
                                   id="foto_dokumen" name="foto_dokumen[]" multiple
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.webp">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Upload dokumen pendukung jika diperlukan. Bisa multiple files. Maksimal 5MB per file.
                            </div>
                            @error('foto_dokumen.*')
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

                        <!-- Automatic Fields -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <div class="d-flex">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <div>
                                            <small>
                                                <strong>Informasi:</strong>
                                                <ul class="mb-0 mt-1">
                                                    <li>Nomor permohonan akan dibuat otomatis</li>
                                                    <li>Status awal: Pending</li>
                                                    <li>Tanggal pengajuan: {{ now()->format('d/m/Y H:i') }}</li>
                                                    <li>Anda dapat menambahkan dokumen pendukung jika diperlukan</li>
                                                </ul>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-paper-plane me-2"></i> Ajukan Permohonan
                            </button>
                            <a href="{{ route('permohonan-surat.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="reset" class="btn btn-outline-warning">
                                <i class="fas fa-redo me-2"></i> Reset Form
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Card Footer -->
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Pastikan data yang dimasukkan sudah benar sebelum diajukan
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('foto_dokumen');
    const previewContainer = document.getElementById('previewContainer');
    const filePreview = document.getElementById('filePreview');

    if (fileInput) {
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
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi!');
            }
        });
    }

    // Reset validation on change
    const jenisSelect = document.querySelector('select[name="jenis_id"]');
    if (jenisSelect) {
        jenisSelect.addEventListener('change', function() {
            this.classList.remove('is-invalid');
        });
    }
});
</script>
@endpush