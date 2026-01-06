@extends('layouts.admin.app')

@section('title', 'Tambah Riwayat Status')

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item"><a href="{{ route('riwayat-status.index', $permohonan->permohonan_id) }}">Riwayat Status</a></li>
    <li class="breadcrumb-item active">Tambah Riwayat</li>
@endsection

@section('page-title', 'Tambah Riwayat Status')
@section('page-description', 'Tambah catatan status untuk permohonan ' . $permohonan->nomor_pemohonan)

@section('page-actions')
    <a href="{{ route('riwayat-status.index', $permohonan->permohonan_id) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Riwayat Status
                    </h5>
                </div>

                <div class="card-body">
                    <!-- Info Permohonan -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle fa-lg"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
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

                    <form action="{{ route('riwayat-status.store', $permohonan->permohonan_id) }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                   <option value="draft" {{ old('status', $item->status) == 'draft' ? 'selected' : '' }}>
    Draft
</option>
<option value="diajukan" {{ old('status', $item->status) == 'diajukan' ? 'selected' : '' }}>
    Diajukan
</option>
                                    <option value="diproses" {{ old('status') == 'diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>
                                    <option value="ditolak" {{ old('status') == 'ditolak' ? 'selected' : '' }}>
                                        Ditolak
                                    </option>
                                    <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>
                                <div class="form-text text-muted">
                                    Pilih status terkini dari permohonan ini
                                </div>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Waktu Status <span class="text-danger">*</span></label>
                                <input type="datetime-local" 
                                       class="form-control @error('waktu') is-invalid @enderror"
                                       name="waktu" 
                                       value="{{ old('waktu', now()->format('Y-m-d\TH:i')) }}"
                                       required>
                                <div class="form-text text-muted">
                                    Waktu ketika status ini berlaku
                                </div>
                                @error('waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                      name="keterangan"
                                      rows="4"
                                      placeholder="Tambahkan keterangan mengenai perubahan status ini...">{{ old('keterangan') }}</textarea>
                            <div class="form-text text-muted">
                                Berikan penjelasan atau catatan penting mengenai status ini
                            </div>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Petugas yang mengupdate (otomatis dari user login) -->
                        <input type="hidden" name="petugas_warga_id" value="{{ auth()->user()->warga->warga_id ?? '' }}">

                        <!-- Warning Alert -->
                        <div class="alert alert-warning mb-4">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <strong>Perhatian:</strong>
                                    <p class="mb-0 small">
                                        Riwayat status ini akan tercatat atas nama <strong>{{ auth()->user()->name }}</strong>. 
                                        Pastikan informasi yang dimasukkan akurat dan sesuai.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i> Simpan Riwayat
                            </button>
                            <a href="{{ route('riwayat-status.index', $permohonan->permohonan_id) }}" class="btn btn-outline-secondary">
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
                                <i class="fas fa-user me-1"></i>
                                Anda login sebagai: <strong>{{ auth()->user()->name }}</strong>
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Waktu server: {{ now()->format('d/m/Y H:i') }}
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
        // Auto-fill current datetime if empty
        const waktuInput = document.querySelector('input[name="waktu"]');
        if (waktuInput && !waktuInput.value) {
            const now = new Date();
            const timezoneOffset = now.getTimezoneOffset() * 60000;
            const localISOTime = new Date(now - timezoneOffset).toISOString().slice(0, 16);
            waktuInput.value = localISOTime;
        }

        // Character counter for keterangan
        const keteranganTextarea = document.querySelector('textarea[name="keterangan"]');
        const charCounter = document.createElement('div');
        charCounter.className = 'form-text text-end';
        charCounter.id = 'charCount';
        charCounter.textContent = '0 karakter';
        
        if (keteranganTextarea) {
            keteranganTextarea.parentNode.appendChild(charCounter);
            
            keteranganTextarea.addEventListener('input', function() {
                charCounter.textContent = this.value.length + ' karakter';
            });
            
            // Initialize character count
            keteranganTextarea.dispatchEvent(new Event('input'));
        }

        // Status change confirmation
        const statusSelect = document.querySelector('select[name="status"]');
        if (statusSelect) {
            statusSelect.addEventListener('change', function() {
                if (this.value && !confirm('Yakin ingin mengubah status menjadi "' + this.options[this.selectedIndex].text + '"?')) {
                    this.value = '';
                }
            });
        }
    });
</script>
@endpush