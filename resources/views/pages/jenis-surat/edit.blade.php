@extends('layouts.admin.app')

@section('title', 'Edit Jenis Surat - ' . $surat->nama_jenis)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('jenis-surat.index') }}">Jenis Surat</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('page-title', 'Edit Jenis Surat - ' . $surat->nama_jenis)
@section('page-description', 'Perbarui informasi jenis surat')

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
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>Edit Jenis Surat - {{ $surat->nama_jenis }}
                        </h5>
                        <span class="badge bg-light text-dark">
                            {{ $surat->kode }}
                        </span>
                    </div>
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

                    <form action="{{ route('jenis-surat.update', $surat->jenis_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Jenis Surat <span class="text-danger">*</span></label>
                                <input type="text" name="kode" 
                                       class="form-control @error('kode') is-invalid @enderror"
                                       value="{{ old('kode', $surat->kode) }}" 
                                       required>
                                <div class="form-text text-muted">
                                    Kode unik untuk jenis surat
                                </div>
                                @error('kode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Jenis Surat <span class="text-danger">*</span></label>
                                <input type="text" name="nama_jenis" 
                                       class="form-control @error('nama_jenis') is-invalid @enderror"
                                       value="{{ old('nama_jenis', $surat->nama_jenis) }}" 
                                       required>
                                <div class="form-text text-muted">
                                    Nama lengkap jenis surat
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
                                   value="{{ old('syarat_json', $surat->syarat_json ? implode(', ', json_decode($surat->syarat_json, true) ?? []) : '') }}" 
                                   placeholder="Contoh: KTP, KK, Surat Pengantar RT">
                            <div class="form-text text-muted">
                                Masukkan syarat yang diperlukan, pisahkan dengan koma
                            </div>
                            @error('syarat_json')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- File Terupload --}}
                        @if($mediaFiles->count() > 0)
                        <div class="border rounded p-3 mb-3 bg-light">
                            <label class="form-label fw-medium small mb-2 d-flex align-items-center">
                                <i class="fas fa-file-multiple me-1 text-primary"></i> Template Terupload
                                <span class="badge bg-primary ms-2">{{ $mediaFiles->count() }} file</span>
                            </label>
                            <div class="row g-2">
                                @foreach($mediaFiles as $file)
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="border rounded p-2 bg-white">
                                            <div class="d-flex align-items-start">
                                                @if(str_contains($file->mime_type, 'image'))
                                                    <img src="{{ Storage::url($file->file_url) }}"
                                                         class="rounded me-2"
                                                         style="width: 50px; height: 50px; object-fit: cover;"
                                                         onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjUwIiBoZWlnaHQ9IjUwIiByeD0iNCIgZmlsbD0iI0YzRjRGNiIvPgo8cGF0aCBkPSJNMjUgMTVDMzAuNTIyOSAxNSAzNSAxOS40NzcxIDM1IDI1QzM1IDMwLjUyMjkgMzAuNTIyOSAzNSAyNSAzNUMyMy44MjE4IDM1IDIyLjY5MDYgMzQuNzY1OSAyMS42NTgxIDM0LjM1NzMiCiAgIHN0cm9rZT0iI0Q1RDZEQiIgc3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiLz4KPC9zdmc+Cg==';">
                                                @elseif(str_contains($file->mime_type, 'pdf'))
                                                    <i class="fas fa-file-pdf text-danger me-2" style="font-size: 24px;"></i>
                                                @else
                                                    <i class="fas fa-file text-secondary me-2" style="font-size: 24px;"></i>
                                                @endif
                                                <div class="flex-grow-1">
                                                    <div class="small text-truncate">{{ $file->caption ?? basename($file->file_url) }}</div>
                                                    <div class="form-check small mt-1 mb-0">
                                                        <input class="form-check-input" type="checkbox"
                                                               name="delete_media[]"
                                                               value="{{ $file->media_id }}"
                                                               id="del_{{ $file->media_id }}">
                                                        <label class="form-check-label" for="del_{{ $file->media_id }}">
                                                            Hapus file
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- Upload Baru --}}
                        <div class="border rounded p-3 mb-3 bg-light">
                            <label class="form-label fw-medium small mb-2 d-flex align-items-center">
                                <i class="fas fa-file-plus me-1 text-success"></i> Upload Template Baru
                            </label>
                            <input type="file" class="form-control form-control-sm @error('foto_template.*') is-invalid @enderror"
                                   name="foto_template[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.webp" id="fileInput">
                            <div class="form-text small mt-1">
                                <i class="fas fa-info-circle me-1"></i>
                                File yang diizinkan: JPG, PNG, PDF, DOC, DOCX, WEBP (Maks. 5MB per file)
                            </div>
                            @error('foto_template.*')
                                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                            @enderror

                            {{-- Preview Area --}}
                            <div id="previewContainer" class="mt-3 d-none">
                                <label class="form-label fw-medium small mb-2">Preview File:</label>
                                <div class="row g-2" id="imagePreview">
                                    {{-- Preview akan muncul di sini --}}
                                </div>
                            </div>
                        </div>

                        <!-- Usage Statistics -->
                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-chart-bar me-2"></i>
                                <div>
                                    <small>
                                        <strong>Statistik Penggunaan:</strong>
                                        <ul class="mb-0 mt-1">
                                            <li>Total Permohonan: {{ $surat->permohonans_count ?? $surat->permohonans->count() }}</li>
                                            <li>Template: {{ $mediaFiles->count() }} file</li>
                                            <li>Dibuat: {{ $surat->created_at->format('d/m/Y H:i') }}</li>
                                            <li>Terakhir diupdate: {{ $surat->updated_at->format('d/m/Y H:i') }}</li>
                                        </ul>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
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
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-id-badge me-1"></i>
                                ID Jenis Surat: {{ $surat->jenis_id }}
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Terakhir diupdate: {{ $surat->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Format kode to uppercase
    const kodeInput = document.querySelector('input[name="kode"]');
    if (kodeInput) {
        kodeInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    }

    // File preview functionality
    const fileInput = document.getElementById('fileInput');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');

    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const files = e.target.files;
            imagePreview.innerHTML = '';

            if (files.length > 0) {
                previewContainer.classList.remove('d-none');

                for (let i = 0; i < Math.min(files.length, 8); i++) {
                    const file = files[i];

                    // Hanya preview untuk gambar
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            const col = document.createElement('div');
                            col.className = 'col-6 col-md-4 col-lg-3';

                            const card = document.createElement('div');
                            card.className = 'border rounded p-2 text-center bg-white';

                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'img-fluid rounded mb-1';
                            img.style = 'height: 80px; object-fit: cover;';

                            const fileName = document.createElement('div');
                            fileName.className = 'small text-truncate';
                            fileName.textContent = file.name.length > 15 ? file.name.substring(0, 15) + '...' : file.name;

                            card.appendChild(img);
                            card.appendChild(fileName);
                            col.appendChild(card);
                            imagePreview.appendChild(col);
                        }

                        reader.readAsDataURL(file);
                    } else {
                        // Untuk non-gambar, tampilkan icon
                        const col = document.createElement('div');
                        col.className = 'col-6 col-md-4 col-lg-3';

                        const card = document.createElement('div');
                        card.className = 'border rounded p-2 text-center bg-white';

                        let iconClass = 'fas fa-file';
                        let iconColor = 'text-secondary';

                        if (file.type === 'application/pdf') {
                            iconClass = 'fas fa-file-pdf';
                            iconColor = 'text-danger';
                        }

                        const icon = document.createElement('i');
                        icon.className = `${iconClass} ${iconColor} fs-3`;

                        const fileName = document.createElement('div');
                        fileName.className = 'small text-truncate mt-1';
                        fileName.textContent = file.name.length > 15 ? file.name.substring(0, 15) + '...' : file.name;

                        card.appendChild(icon);
                        card.appendChild(fileName);
                        col.appendChild(card);
                        imagePreview.appendChild(col);
                    }
                }
            } else {
                previewContainer.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush