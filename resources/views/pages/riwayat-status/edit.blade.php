@extends('layouts.admin.app')

@section('title', 'Edit Riwayat Status')

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item"><a href="{{ route('riwayat-status.index', $riwayat->permohonan_id) }}">Riwayat Status</a></li>
    <li class="breadcrumb-item active">Edit Riwayat</li>
@endsection

@section('page-title', 'Edit Riwayat Status')
@section('page-description', 'Perbarui informasi riwayat status')

@section('page-actions')
    <a href="{{ route('riwayat-status.index', $riwayat->permohonan_id) }}" class="btn btn-secondary">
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
                            <i class="fas fa-edit me-2"></i>Edit Riwayat Status
                        </h5>
                        <span class="badge bg-light text-dark">
                            ID: {{ $riwayat->riwayat_id }}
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

                    <!-- Info Riwayat -->
                    <div class="alert alert-info mb-4">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-history fa-lg"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="alert-heading mb-2">Informasi Riwayat</h6>
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Status:</strong><br>
                                        <span class="badge bg-{{ [
                                            'pending' => 'warning',
                                            'diproses' => 'primary',
                                            'ditolak' => 'danger',
                                            'selesai' => 'success'
                                        ][$riwayat->status] ?? 'secondary' }}">
                                            {{ ucfirst($riwayat->status) }}
                                        </span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Petugas:</strong><br>
                                        {{ $riwayat->petugas->nama ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Waktu:</strong><br>
                                        {{ $riwayat->waktu->format('d/m/Y H:i') }}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Dibuat:</strong><br>
                                        {{ $riwayat->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Info Permohonan -->
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-file-alt me-2"></i>Informasi Permohonan
                        </h6>
                        <div class="row">
                            <div class="col-md-3">
                                <strong>No. Permohonan:</strong><br>
                                <span class="text-primary">{{ $permohonan->nomor_pemohonan }}</span>
                            </div>
                            <div class="col-md-3">
                                <strong>Pemohon:</strong><br>
                                {{ $permohonan->pemohon->nama ?? 'N/A' }}
                            </div>
                            <div class="col-md-3">
                                <strong>Jenis Surat:</strong><br>
                                {{ $permohonan->jenisSurat->nama_jenis ?? 'N/A' }}
                            </div>
                            <div class="col-md-3">
                                <strong>Tanggal Pengajuan:</strong><br>
                                {{ $permohonan->tanggal_pengajuan->format('d/m/Y') }}
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('riwayat-status.update', $riwayat->riwayat_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror"
                                        name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="pending" {{ old('status', $riwayat->status) == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>
                                    <option value="diproses" {{ old('status', $riwayat->status) == 'diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>
                                    <option value="ditolak" {{ old('status', $riwayat->status) == 'ditolak' ? 'selected' : '' }}>
                                        Ditolak
                                    </option>
                                    <option value="selesai" {{ old('status', $riwayat->status) == 'selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Waktu Status <span class="text-danger">*</span></label>
                                <input type="datetime-local" 
                                       class="form-control @error('waktu') is-invalid @enderror"
                                       name="waktu"
                                       value="{{ old('waktu', $riwayat->waktu->format('Y-m-d\TH:i')) }}"
                                       required>
                                <div class="form-text text-muted">
                                    Waktu ketika status ini berlaku
                                </div>
                                @error('waktu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror"
                                      name="keterangan"
                                      rows="4"
                                      placeholder="Tambahkan keterangan mengenai perubahan status ini...">{{ old('keterangan', $riwayat->keterangan) }}</textarea>
                            <div class="d-flex justify-content-between">
                                <div class="form-text text-muted">
                                    Berikan penjelasan atau catatan penting mengenai status ini
                                </div>
                                <div class="form-text text-muted" id="charCount">0 karakter</div>
                            </div>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(auth()->user()->isSuperAdmin())
                        <div class="mb-4">
                            <label class="form-label">Petugas Penanggung Jawab</label>
                            <select class="form-select @error('petugas_warga_id') is-invalid @enderror"
                                    name="petugas_warga_id">
                                <option value="">-- Pilih Petugas --</option>
                                @foreach($petugasList as $petugas)
                                    <option value="{{ $petugas->warga_id }}"
                                            {{ old('petugas_warga_id', $riwayat->petugas_warga_id) == $petugas->warga_id ? 'selected' : '' }}>
                                        {{ $petugas->nama }} ({{ $petugas->user->email ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted">
                                Hanya Super Admin yang dapat mengganti petugas
                            </div>
                            @error('petugas_warga_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @else
                        <input type="hidden" name="petugas_warga_id" value="{{ $riwayat->petugas_warga_id }}">
                        @endif

                        <!-- Warning Alert -->
                        <div class="alert alert-warning mb-4">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <strong>Perhatian:</strong>
                                    <p class="mb-0 small">
                                        Perubahan riwayat status akan mempengaruhi timeline permohonan.
                                        Pastikan informasi yang dimasukkan akurat.
                                        @if(auth()->user()->isSuperAdmin())
                                            <br>
                                            <span class="text-danger">
                                                <i class="fas fa-shield-alt me-1"></i>
                                                Anda login sebagai Super Admin dan dapat mengubah semua data.
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                @if(auth()->user()->isSuperAdmin())
                                <button type="button" class="btn btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal">
                                    <i class="fas fa-trash me-2"></i>Hapus Riwayat
                                </button>
                                @endif
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('riwayat-status.index', $riwayat->permohonan_id) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i> Batal
                                </a>
                                <button type="reset" class="btn btn-outline-warning">
                                    <i class="fas fa-redo me-2"></i> Reset
                                </button>
                            </div>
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
                                <i class="fas fa-history me-1"></i>
                                Terakhir diupdate: {{ $riwayat->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal (Hanya untuk Super Admin) -->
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Character counter for keterangan
        const keteranganTextarea = document.querySelector('textarea[name="keterangan"]');
        const charCounter = document.getElementById('charCount');
        
        if (keteranganTextarea && charCounter) {
            keteranganTextarea.addEventListener('input', function() {
                charCounter.textContent = this.value.length + ' karakter';
            });
            
            // Initialize character count
            keteranganTextarea.dispatchEvent(new Event('input'));
        }

        // Confirm sebelum submit
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const statusSelect = this.querySelector('select[name="status"]');
                const statusText = statusSelect.options[statusSelect.selectedIndex].text;
                
                if (!confirm(`Yakin ingin mengubah status menjadi "${statusText}"?`)) {
                    e.preventDefault();
                }
            });
        }

        // Auto-fill current datetime if waktu is empty
        const waktuInput = document.querySelector('input[name="waktu"]');
        if (waktuInput && !waktuInput.value) {
            const now = new Date();
            const timezoneOffset = now.getTimezoneOffset() * 60000;
            const localISOTime = new Date(now - timezoneOffset).toISOString().slice(0, 16);
            waktuInput.value = localISOTime;
        }
    });
</script>
@endpush