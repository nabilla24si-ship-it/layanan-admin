@extends('layouts.admin.app')

@section('title', 'Detail Permohonan Surat - ' . $permohonan->nomor_pemohonan)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('permohonan-surat.index') }}">Permohonan Surat</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('page-title', 'Detail Permohonan Surat')
@section('page-description', 'Informasi lengkap permohonan surat ' . $permohonan->nomor_pemohonan)

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('permohonan-surat.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
        <a href="{{ route('permohonan-surat.edit', $permohonan->permohonan_id) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        @endif
        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
        <a href="{{ route('berkas-persyaratan.index', $permohonan->permohonan_id) }}" class="btn btn-primary">
            <i class="fas fa-file-alt me-2"></i>Berkas Persyaratan
        </a>
        @endif
        <a href="{{ route('riwayat-status.show', $permohonan->permohonan_id) }}" class="btn btn-info">
            <i class="fas fa-history me-2"></i>Riwayat
        </a>
    </div>
@endsection

@section('content')
    <div class="row">
        <!-- Detail Permohonan -->
        <div class="col-lg-8">
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>Detail Permohonan Surat
                        </h5>
                        <span class="badge bg-light text-dark">
                            {{ $permohonan->nomor_pemohonan }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Header Info -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h3 class="text-primary mb-2">{{ $permohonan->jenisSurat->nama_jenis ?? 'N/A' }}</h3>
                            <p class="text-muted mb-0">
                                <i class="fas fa-calendar me-2"></i>
                                Diajukan: {{ $permohonan->tanggal_pengajuan->format('d F Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>No. Permohonan:</strong><br>
                                <span class="text-primary fs-5">{{ $permohonan->nomor_pemohonan }}</span>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Status:</strong><br>
                                @php
                                    $statusInfo = $permohonan->status_label;
                                @endphp
                                <span class="badge bg-{{ $statusInfo['class'] }} fs-6">
                                    {{ $statusInfo['text'] }}
                                </span>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Pemohon:</strong><br>
                                <div class="d-flex align-items-center mt-2">
                                    <div class="avatar-sm me-3">
                                        <div class="avatar-initial bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            {{ strtoupper(substr($permohonan->pemohon->nama ?? '?', 0, 1)) }}
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">{{ $permohonan->pemohon->nama ?? 'N/A' }}</h6>
                                        <p class="text-muted small mb-0">{{ $permohonan->pemohon->nik ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Jenis Surat:</strong><br>
                                <span class="badge bg-info fs-6">
                                    {{ $permohonan->jenisSurat->kode ?? '-' }}
                                </span>
                                <p class="mt-1 mb-0">{{ $permohonan->jenisSurat->nama_jenis ?? 'N/A' }}</p>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Terakhir Diupdate:</strong><br>
                                {{ $permohonan->updated_at->format('d/m/Y H:i') }}
                                <small class="text-muted">({{ $permohonan->updated_at->diffForHumans() }})</small>
                            </div>
                            
                            <div class="mb-3">
                                <strong>Kode Surat:</strong><br>
                                <code class="fs-5">{{ $permohonan->jenisSurat->kode ?? 'N/A' }}</code>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan -->
                    @if($permohonan->catatan)
                    <div class="mt-4">
                        <h6 class="text-muted mb-3">
                            <i class="fas fa-sticky-note me-2"></i>Catatan:
                        </h6>
                        <div class="alert alert-light border">
                            <p class="mb-0">{{ $permohonan->catatan }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Dokumen Pendukung -->
            @if($mediaFiles->count() > 0)
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-file-upload me-2"></i>Dokumen Pendukung
                        <span class="badge bg-primary">{{ $mediaFiles->count() }} file</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($mediaFiles as $file)
                        <div class="col-md-4 col-6">
                            <div class="border rounded p-3 text-center">
                                @if(str_contains($file->mime_type, 'image'))
                                    <img src="{{ Storage::url('uploads/permohonan_surat/' . $file->file_name) }}"
                                         alt="{{ $file->caption }}"
                                         class="img-fluid rounded mb-2"
                                         style="height: 120px; object-fit: cover;"
                                         onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTIwIiBoZWlnaHQ9IjEyMCIgdmlld0JveD0iMCAwIDEyMCAxMjAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMjAiIGhlaWdodD0iMTIwIiByeD0iNCIgZmlsbD0iI0YzRjRGNiIvPgo8cGF0aCBkPSJNNjAgNDVDNzYgNDUgOTAgNTkgOTAgNzVDOTAgOTEgNzYgMTA1IDYwIDEwNUM0NCAxMDUgMzAgOTEgMzAgNzVDMzAgNTkgNDQgNDUgNjAgNDVaIiBzdHJva2U9IiNENUQ2REIiIHN0cm9rZS13aWR0aD0iMiIvPgo8L3N2Zz4K';">
                                @elseif(str_contains($file->mime_type, 'pdf'))
                                    <i class="fas fa-file-pdf fa-3x text-danger mb-2"></i>
                                @else
                                    <i class="fas fa-file fa-3x text-secondary mb-2"></i>
                                @endif
                                <p class="small text-truncate mb-1">{{ $file->caption }}</p>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ Storage::url('uploads/permohonan_surat/' . $file->file_name) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ Storage::url('uploads/permohonan_surat/' . $file->file_name) }}"
                                       download
                                       class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Berkas Persyaratan -->
            @if($berkasPersyaratan->count() > 0)
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-contract me-2"></i>Berkas Persyaratan
                            <span class="badge bg-primary">{{ $berkasPersyaratan->count() }} berkas</span>
                        </h5>
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                        <a href="{{ route('berkas-persyaratan.create', $permohonan->permohonan_id) }}" 
                           class="btn btn-sm btn-success">
                            <i class="fas fa-plus me-1"></i>Tambah Berkas
                        </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Berkas</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($berkasPersyaratan as $berkas)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $berkas->nama_berkas }}</td>
                                    <td>
                                        @if($berkas->valid)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Valid
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i>Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('berkas-persyaratan.show', $berkas->berkas_id) }}" 
                                               class="btn btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                                            <a href="{{ route('berkas-persyaratan.edit', $berkas->berkas_id) }}" 
                                               class="btn btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar - Actions & Info -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-cogs me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                            <!-- Update Status Form -->
                            <form action="{{ route('permohonan-surat.update-status', $permohonan->permohonan_id) }}" method="POST" class="mb-3">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label small">Ubah Status:</label>
                                    <div class="input-group">
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="diajukan" {{ old('status', $permohonan->status) == 'diajukan' ? 'selected' : '' }}>
    Diajukan
</option>
                                            <option value="diproses" {{ $permohonan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="ditolak" {{ $permohonan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                            <option value="selesai" {{ $permohonan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <textarea name="keterangan" 
                                              class="form-control form-control-sm" 
                                              rows="2"
                                              placeholder="Keterangan (opsional)"></textarea>
                                </div>
                            </form>
                        @endif

                        <!-- Download Button -->
                        @if($mediaFiles->count() > 0)
                            <button type="button" class="btn btn-success" id="downloadAllBtn">
                                <i class="fas fa-download me-2"></i>Download Semua Dokumen
                            </button>
                        @endif

                        <!-- View Berkas -->
                        @if($berkasPersyaratan->count() > 0)
                            <a href="{{ route('berkas-persyaratan.index', $permohonan->permohonan_id) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-file-alt me-2"></i>Lihat Berkas Persyaratan
                            </a>
                        @else
                            <div class="alert alert-info mb-0">
                                <small>
                                    <i class="fas fa-info-circle me-1"></i>
                                    Belum ada berkas persyaratan. 
                                    @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas())
                                        <a href="{{ route('berkas-persyaratan.create', $permohonan->permohonan_id) }}" class="text-primary">
                                            Tambah sekarang
                                        </a>
                                    @endif
                                </small>
                            </div>
                        @endif

                        <!-- View Riwayat -->
                        <a href="{{ route('riwayat-status.show', $permohonan->permohonan_id) }}" 
                           class="btn btn-info">
                            <i class="fas fa-history me-2"></i>Lihat Riwayat Status
                        </a>

                        <!-- Delete Button (Admin only) -->
                        @if(auth()->user()->isSuperAdmin())
                            <button type="button"
                                    class="btn btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-2"></i>Hapus Permohonan
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Syarat Jenis Surat -->
            @if($permohonan->jenisSurat && $permohonan->jenisSurat->syarat_json)
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-list-check me-2"></i>Syarat yang Diperlukan
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $syaratList = json_decode($permohonan->jenisSurat->syarat_json, true) ?? [];
                    @endphp
                    @if(count($syaratList) > 0)
                        <ul class="list-unstyled mb-0">
                            @foreach($syaratList as $index => $syarat)
                            <li class="mb-2">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-check-circle text-success me-2 mt-1"></i>
                                    <span>{{ $syarat }}</span>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted small mb-0">Tidak ada syarat khusus</p>
                    @endif
                </div>
            </div>
            @endif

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
                                <strong>ID Permohonan:</strong>
                            </p>
                            <p class="small mb-1">
                                <strong>ID Pemohon:</strong>
                            </p>
                            <p class="small mb-1">
                                <strong>ID Jenis:</strong>
                            </p>
                            <p class="small mb-0">
                                <strong>Dibuat:</strong>
                            </p>
                        </div>
                        <div class="col-6 text-end">
                            <p class="small mb-1">{{ $permohonan->permohonan_id }}</p>
                            <p class="small mb-1">{{ $permohonan->pemohon_warga_id }}</p>
                            <p class="small mb-1">{{ $permohonan->jenis_id }}</p>
                            <p class="small mb-0">{{ $permohonan->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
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
                        <h6 class="alert-heading">Hapus Permohonan?</h6>
                        <p>Apakah Anda yakin ingin menghapus permohonan ini?</p>
                        <ul class="mb-3">
                            <li><strong>No. Permohonan:</strong> {{ $permohonan->nomor_pemohonan }}</li>
                            <li><strong>Pemohon:</strong> {{ $permohonan->pemohon->nama ?? 'N/A' }}</li>
                            <li><strong>Jenis Surat:</strong> {{ $permohonan->jenisSurat->nama_jenis ?? 'N/A' }}</li>
                            <li><strong>Status:</strong> {{ ucfirst($permohonan->status) }}</li>
                        </ul>
                        <p class="mb-0 text-danger">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            <strong>Perhatian:</strong> Semua data terkait (berkas, riwayat, dokumen) akan dihapus permanen.
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <form action="{{ route('permohonan-surat.destroy', $permohonan->permohonan_id) }}" method="POST">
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Download all files
        const downloadAllBtn = document.getElementById('downloadAllBtn');
        if (downloadAllBtn) {
            downloadAllBtn.addEventListener('click', function() {
                @foreach($mediaFiles as $file)
                    const link{{ $loop->index }} = document.createElement('a');
                    link{{ $loop->index }}.href = "{{ Storage::url('uploads/permohonan_surat/' . $file->file_name) }}";
                    link{{ $loop->index }}.download = "{{ $file->file_name }}";
                    document.body.appendChild(link{{ $loop->index }});
                    link{{ $loop->index }}.click();
                    document.body.removeChild(link{{ $loop->index }});
                @endforeach
                
                alert('Semua file akan didownload. Silahkan periksa folder downloads Anda.');
            });
        }

        // Confirm status change
        const statusForm = document.querySelector('form[action*="update-status"]');
        if (statusForm) {
            statusForm.addEventListener('submit', function(e) {
                const statusSelect = this.querySelector('select[name="status"]');
                const currentStatus = "{{ $permohonan->status }}";
                const newStatus = statusSelect.options[statusSelect.selectedIndex].text;
                
                if (currentStatus !== newStatus.toLowerCase()) {
                    if (!confirm(`Yakin mengubah status dari "${currentStatus}" menjadi "${newStatus}"?`)) {
                        e.preventDefault();
                    }
                }
            });
        }
    });
</script>
@endpush