@extends('layouts.admin.app')

@section('title', 'Edit Berkas Persyaratan - ' . $berkas->nama_berkas)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item"><a href="{{ route('berkas-persyaratan.index', $berkas->permohonan_id) }}">Berkas Persyaratan</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('page-title', 'Edit Berkas Persyaratan')
@section('page-description', 'Perbarui informasi berkas persyaratan')

@section('page-actions')
    <a href="{{ route('berkas-persyaratan.index', $berkas->permohonan_id) }}" class="btn btn-secondary">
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
                            <i class="fas fa-edit me-2"></i>Edit Berkas Persyaratan
                        </h5>
                        <span class="badge bg-light text-dark">
                            {{ $berkas->nama_berkas }}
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

                    <!-- Info Berkas -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-file-alt fa-lg"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="alert-heading mb-2">Informasi Berkas</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Nama:</strong><br>
                                        {{ $berkas->nama_berkas }}
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Status:</strong><br>
                                        <span class="badge bg-{{ $berkas->valid ? 'success' : 'warning' }}">
                                            {{ $berkas->valid ? '✓ Valid' : '⏳ Pending' }}
                                        </span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>File:</strong><br>
                                        <span class="badge bg-info">{{ $mediaFiles->count() }} file</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Permohonan -->
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-info-circle me-2"></i>Informasi Permohonan
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>No. Permohonan:</strong><br>
                                <span class="text-primary">{{ $berkas->permohonan->nomor_pemohonan }}</span>
                            </div>
                            <div class="col-md-6">
                                <strong>Pemohon:</strong><br>
                                {{ $berkas->permohonan->pemohon->nama ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('berkas-persyaratan.update', $berkas->berkas_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Berkas <span class="text-danger">*</span></label>
                            <input type="text" name="nama_berkas" 
                                   class="form-control @error('nama_berkas') is-invalid @enderror"
                                   value="{{ old('nama_berkas', $berkas->nama_berkas) }}" 
                                   placeholder="Contoh: KTP, Kartu Keluarga, Surat Pengantar RT"
                                   required>
                            <div class="form-text text-muted">
                                Berikan nama yang jelas untuk berkas ini
                            </div>
                            @error('nama_berkas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- File Terupload --}}
                        <div class="border rounded p-3 mb-3 bg-light">
                            <label class="form-label fw-medium small mb-2 d-flex align-items-center">
                                <i class="fas fa-file-multiple me-1 text-primary"></i> File Terupload
                                <span class="badge bg-primary ms-2">{{ $mediaFiles->count() }} file</span>
                            </label>
                            @if($mediaFiles->count() > 0)
                                <div class="row g-2">
                                    @foreach($mediaFiles as $file)
                                        <div class="col-6 col-md-4 col-lg-3">
                                            <div class="border rounded p-2 bg-white">
                                                <div class="d-flex align-items-start">
                                                  @if(str_contains($file->mime_type, 'image'))
    <div class="position-relative" style="width: 50px; height: 50px;">
        <img src="{{ asset('storage/uploads/berkas_persyaratan/' . $file->file_name) }}"
             class="rounded me-2"
             style="width: 50px; height: 50px; object-fit: cover;"
             onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTAiIGhlaWdodD0iNTAiIHZpZXdCb3g9IjAgMCA1MCA1MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjUwIiBoZWlnaHQ9IjUwIiByeD0iNCIgZmlsbD0iI0YzRjRGNiIvPgo8cGF0aCBkPSJNMjUgMTVDMzAuNTIyOSAxNSAzNSAxOS40NzcxIDM1IDI1QzM1IDMwLjUyMjkgMzAuNTIyOSAzNSAyNSAzNUMyMy44MjE4IDM1IDIyLjY5MDYgMzQuNzY1OSAyMS42NTgxIDM0LjM1NzMiCiAgIHN0cm9rZT0iI0Q1RDZEQiIgc3Ryb2tlLXdpZHRoPSIyIiBzdHJva2UtbGluZWNhcD0icm91bmQiLz4KPC9zdmc+Cg==';">
        <a href="{{ asset('storage/uploads/berkas_persyaratan/' . $file->file_name) }}" 
           target="_blank"
           class="position-absolute top-0 end-0 bg-white rounded-circle shadow-sm"
           style="width: 18px; height: 18px; text-align: center; line-height: 18px;">
            <i class="fas fa-external-link-alt fa-xs text-primary"></i>
        </a>
    </div>
@elseif(str_contains($file->mime_type, 'pdf'))
    <i class="fas fa-file-pdf text-danger me-2" style="font-size: 24px;"></i>
@else
    <i class="fas fa-file text-secondary me-2" style="font-size: 24px;"></i>
@endif
                                                    <div class="flex-grow-1">
                                                        <div class="small text-truncate">{{ $file->file_name }}</div>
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
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-file text-muted" style="font-size: 40px;"></i>
                                    <p class="small text-muted mt-2 mb-0">Belum ada file terupload</p>
                                </div>
                            @endif
                        </div>

                        {{-- Upload Baru --}}
                        <div class="border rounded p-3 mb-3 bg-light">
                            <label class="form-label fw-medium small mb-2 d-flex align-items-center">
                                <i class="fas fa-file-plus me-1 text-success"></i> Upload File Baru
                            </label>
                            <input type="file" class="form-control form-control-sm @error('foto_berita_acara.*') is-invalid @enderror"
                                   name="foto_berita_acara[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.webp" id="fileInput">
                            <div class="form-text small mt-1">
                                <i class="fas fa-info-circle me-1"></i>
                                File yang diizinkan: JPG, PNG, PDF, DOC, DOCX, WEBP (Maks. 5MB per file)
                            </div>
                            @error('foto_berita_acara.*')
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

                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                        <div class="mb-4">
                            <label class="form-label">Validasi Berkas</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="valid"
                                       name="valid"
                                       value="1"
                                       {{ old('valid', $berkas->valid) ? 'checked' : '' }}>
                                <label class="form-check-label" for="valid">
                                    Tandai sebagai <strong>Valid</strong>
                                </label>
                            </div>
                            <div class="form-text text-muted">
                                Centang jika berkas sudah memenuhi persyaratan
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
                                        Perubahan yang disimpan akan langsung memperbarui data berkas.
                                        Pastikan informasi yang dimasukkan sudah benar.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('berkas-persyaratan.index', $berkas->permohonan_id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="reset" class="btn btn-outline-warning">
                                <i class="fas fa-redo me-2"></i> Reset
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
                                ID Berkas: {{ $berkas->berkas_id }}
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Terakhir diupdate: {{ $berkas->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .form-control-sm, .form-select-sm {
        padding: 6px 12px !important;
        font-size: 14px !important;
        height: 36px !important;
    }

    textarea.form-control-sm {
        min-height: 80px !important;
        resize: vertical;
    }

    .form-label.small {
        font-size: 13px !important;
        margin-bottom: 4px !important;
        color: #495057 !important;
        font-weight: 500;
    }

    .border {
        border: 1px solid #dee2e6 !important;
    }

    .border.rounded {
        border-radius: 6px !important;
    }

    .bg-light {
        background-color: #f8f9fa !important;
    }

    .badge {
        padding: 2px 6px !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        border-radius: 4px !important;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('fileInput');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');

    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const files = e.target.files;
            imagePreview.innerHTML = '';

            if (files.length > 0) {
                previewContainer.classList.remove('d-none');

                for (let i = 0; i < Math.min(files.length, 8); i++) { // Maks 8 preview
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