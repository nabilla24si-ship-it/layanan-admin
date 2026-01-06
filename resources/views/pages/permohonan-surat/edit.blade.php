@extends('layouts.admin.app')

@section('title', 'Edit Permohonan Surat - ' . $permohonan->nomor_pemohonan)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('page-title', 'Edit Permohonan Surat')
@section('page-description', 'Perbarui informasi permohonan surat')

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
                        <i class="fas fa-edit me-2"></i>Edit Permohonan Surat - {{ $permohonan->nomor_pemohonan }}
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

                    <form action="{{ route('permohonan-surat.update', $permohonan->permohonan_id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pemohon <span class="text-danger">*</span></label>
                                <select name="pemohon_warga_id" 
                                        class="form-select @error('pemohon_warga_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Pilih Pemohon --</option>
                                    @foreach($warga as $w)
                                        <option value="{{ $w->warga_id }}" {{ old('pemohon_warga_id', $permohonan->pemohon_warga_id) == $w->warga_id ? 'selected' : '' }}>
                                            {{ $w->nama }} - {{ $w->nik ?? 'NIK Tidak Tersedia' }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-muted">
                                    Pilih warga yang mengajukan permohonan
                                </div>
                                @error('pemohon_warga_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Surat <span class="text-danger">*</span></label>
                                <select name="jenis_id" 
                                        class="form-select @error('jenis_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Pilih Jenis Surat --</option>
                                    @foreach($jenisSurat as $jenis)
                                        <option value="{{ $jenis->jenis_id }}" {{ old('jenis_id', $permohonan->jenis_id) == $jenis->jenis_id ? 'selected' : '' }}>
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

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" 
                                        class="form-select @error('status') is-invalid @enderror" 
                                        required>
                                   <option value="diajukan" {{ old('status', $permohonan->status) == 'diajukan' ? 'selected' : '' }}>
    Diajukan
</option>
                                    <option value="diproses" {{ old('status', $permohonan->status) == 'diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>
                                    <option value="ditolak" {{ old('status', $permohonan->status) == 'ditolak' ? 'selected' : '' }}>
                                        Ditolak
                                    </option>
                                    <option value="selesai" {{ old('status', $permohonan->status) == 'selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Permohonan</label>
                                <input type="text" class="form-control" value="{{ $permohonan->nomor_pemohonan }}" readonly>
                                <div class="form-text text-muted">
                                    Nomor permohonan tidak dapat diubah
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Pengajuan</label>
                                <input type="text" class="form-control" 
                                       value="{{ $permohonan->tanggal_pengajuan->format('d/m/Y H:i') }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Terakhir Diupdate</label>
                                <input type="text" class="form-control" 
                                       value="{{ $permohonan->updated_at->format('d/m/Y H:i') }}" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="catatan" 
                                      class="form-control @error('catatan') is-invalid @enderror" 
                                      rows="3"
                                      placeholder="Masukkan catatan tambahan...">{{ old('catatan', $permohonan->catatan) }}</textarea>
                            <div class="form-text text-muted">
                                Catatan tambahan mengenai permohonan ini
                            </div>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Quick Actions -->
                        <div class="alert alert-info mb-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-lightbulb me-2"></i>
                                <div>
                                    <small>
                                        <strong>Tips:</strong> Perubahan status akan mencatat riwayat baru. 
                                        Gunakan menu "Update Status" untuk perubahan status yang lebih detail.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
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
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-id-badge me-1"></i>
                                ID Permohonan: {{ $permohonan->permohonan_id }}
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                Dibuat oleh: {{ $permohonan->created_by ?? 'Sistem' }}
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
        // Confirm before changing status
        const statusSelect = document.querySelector('select[name="status"]');
        if (statusSelect) {
            statusSelect.addEventListener('change', function() {
                const newStatus = this.options[this.selectedIndex].text;
                const oldStatus = "{{ ucfirst($permohonan->status) }}";
                
                if (oldStatus !== newStatus) {
                    if (!confirm(`Yakin mengubah status dari "${oldStatus}" menjadi "${newStatus}"?`)) {
                        this.value = "{{ $permohonan->status }}";
                    }
                }
            });
        }

        // Form validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const pemohonSelect = this.querySelector('select[name="pemohon_warga_id"]');
                const jenisSelect = this.querySelector('select[name="jenis_id"]');
                const statusSelect = this.querySelector('select[name="status"]');
                
                let isValid = true;
                
                if (!pemohonSelect.value) {
                    pemohonSelect.classList.add('is-invalid');
                    isValid = false;
                }
                
                if (!jenisSelect.value) {
                    jenisSelect.classList.add('is-invalid');
                    isValid = false;
                }
                
                if (!statusSelect.value) {
                    statusSelect.classList.add('is-invalid');
                    isValid = false;
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Harap lengkapi semua field yang wajib diisi!');
                }
            });
        }
    });
</script>
@endpush