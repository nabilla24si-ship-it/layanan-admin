@extends('layouts.admin.app')

@section('title', 'Tambah Jenis Surat')

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('jenis-surat.index') }}">Jenis Surat</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('page-title', 'Tambah Jenis Surat')
@section('page-description', 'Form untuk menambahkan jenis surat baru')

@section('page-actions')
    <a href="{{ route('jenis-surat.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Jenis Surat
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

                    <form action="{{ route('jenis-surat.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Jenis Surat <span class="text-danger">*</span></label>
                                <input type="text" name="kode" 
                                       class="form-control @error('kode') is-invalid @enderror"
                                       value="{{ old('kode') }}" 
                                       placeholder="Contoh: SKTM, SKU, SKK"
                                       required>
                                <div class="form-text text-muted">
                                    Kode unik untuk jenis surat (maksimal 20 karakter)
                                </div>
                                @error('kode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Jenis Surat <span class="text-danger">*</span></label>
                                <input type="text" name="nama_jenis" 
                                       class="form-control @error('nama_jenis') is-invalid @enderror"
                                       value="{{ old('nama_jenis') }}" 
                                       placeholder="Contoh: Surat Keterangan Tidak Mampu"
                                       required>
                                <div class="form-text text-muted">
                                    Nama lengkap jenis surat (maksimal 100 karakter)
                                </div>
                                @error('nama_jenis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Syarat (Pisahkan dengan koma)</label>
                            <input type="text" name="syarat_json" 
                                   class="form-control @error('syarat_json') is-invalid @enderror"
                                   value="{{ old('syarat_json') }}" 
                                   placeholder="Contoh: KTP, KK, Surat Pengantar RT">
                            <div class="form-text text-muted">
                                Masukkan syarat yang diperlukan, pisahkan dengan koma
                            </div>
                            @error('syarat_json')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- UPLOAD TEMPLATE FILE --}}
                        <div class="mb-4">
                            <label for="foto_template" class="form-label fw-medium">
                                <i class="fas fa-file-upload me-1"></i>Upload Template Surat (Opsional)
                            </label>
                            <input type="file" class="form-control @error('foto_template.*') is-invalid @enderror"
                                   id="foto_template" name="foto_template[]" multiple
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.webp">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Upload template surat atau contoh dokumen. Bisa multiple files. Maksimal 5MB per file.
                            </div>
                            @error('foto_template.*')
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

                        <div class="mb-3">
                            <label class="form-label">Template Konten Surat (Opsional)</label>
                            <textarea name="template_content" 
                                      class="form-control @error('template_content') is-invalid @enderror" 
                                      rows="6"
                                      placeholder="Masukkan template surat...">{{ old('template_content') }}</textarea>
                            <div class="form-text text-muted">
                                Template ini akan digunakan untuk mencetak surat. Gunakan placeholder seperti: @{{nama}}, @{{nik}}, @{{alamat}}, dll.
                            </div>
                            @error('template_content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Masa Berlaku (hari)</label>
                                <input type="number" name="masa_berlaku_hari" 
                                       class="form-control @error('masa_berlaku_hari') is-invalid @enderror"
                                       value="{{ old('masa_berlaku_hari', 30) }}"
                                       placeholder="30"
                                       min="1">
                                <div class="form-text text-muted">
                                    Masa berlaku surat dalam hari (default: 30 hari)
                                </div>
                                @error('masa_berlaku_hari')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- HAPUS BAGIAN is_active KARENA KOLOM TIDAK ADA DI DATABASE -->
                            <!--
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch mt-4 pt-2">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           role="switch"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           checked>
                                    <label class="form-check-label" for="is_active">
                                        Aktifkan jenis surat
                                    </label>
                                    <div class="form-text text-muted">
                                        Jenis surat akan langsung tersedia untuk permohonan
                                    </div>
                                </div>
                            </div>
                            -->
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan Tambahan</label>
                            <textarea name="keterangan" 
                                      class="form-control @error('keterangan') is-invalid @enderror" 
                                      rows="2"
                                      placeholder="Keterangan tambahan...">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle me-2"></i>
                                <div>
                                    <small>
                                        <strong>Informasi:</strong> 
                                        <ul class="mb-0 mt-1">
                                            <li>Jenis surat yang ditambahkan akan langsung tersedia untuk permohonan surat</li>
                                            <li>Template surat dapat diupload sebagai file atau diisi di kolom textarea</li>
                                            <li>Syarat dapat ditambahkan dengan memisahkan menggunakan koma</li>
                                        </ul>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i> Simpan
                            </button>
                            <a href="{{ route('jenis-surat.index') }}" class="btn btn-outline-secondary">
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
                        Pastikan data yang dimasukkan sudah benar sebelum disimpan
                    </small>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('foto_template');
    const previewContainer = document.getElementById('previewContainer');
    const filePreview = document.getElementById('filePreview');

    // Format kode to uppercase
    const kodeInput = document.querySelector('input[name="kode"]');
    if (kodeInput) {
        kodeInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }

    // File preview functionality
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
            const kode = document.querySelector('input[name="kode"]').value;
            const namaJenis = document.querySelector('input[name="nama_jenis"]').value;
            
            if (!kode || !namaJenis) {
                e.preventDefault();
                alert('Kode dan Nama Jenis Surat wajib diisi!');
            }
        });
    }
});
</script>
@endpush