@extends('layouts.admin.app')

@section('title', 'Detail Warga - ' . $warga->nama)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('warga.index') }}">Data Warga</a></li>
    <li class="breadcrumb-item active">Detail Warga</li>
@endsection

@section('page-title', 'Detail Warga')
@section('page-description', 'Informasi lengkap data warga')

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('warga.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
        <a href="{{ route('warga.edit', $warga->warga_id) }}" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <a href="{{ route('warga.create') }}" class="btn btn-success">
            <i class="fas fa-plus me-2"></i>Tambah Baru
        </a>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body text-center">
                    @if($warga->foto_profil)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $warga->foto_profil) }}" 
                                 alt="{{ $warga->nama }}" 
                                 class="img-fluid rounded-circle border border-4 border-primary"
                                 style="width: 200px; height: 200px; object-fit: cover;">
                        </div>
                    @else
                        <div class="mb-4">
                            <div class="avatar-placeholder rounded-circle d-inline-flex align-items-center justify-content-center"
                                 style="width: 200px; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                <span class="text-white" style="font-size: 4rem; font-weight: bold;">
                                    {{ strtoupper(substr($warga->nama, 0, 1)) }}
                                </span>
                            </div>
                        </div>
                    @endif

                    <h3 class="mb-2">{{ $warga->nama }}</h3>
                    <p class="text-muted mb-3">
                        <i class="fas fa-id-card me-1"></i>
                        ID: #{{ $warga->warga_id }}
                    </p>

                    <div class="mb-4">
                        <span class="badge bg-primary fs-6 p-2">
                            <i class="fas fa-user me-1"></i>
                            Warga Desa
                        </span>
                    </div>

                    <div class="d-grid gap-2">
                        @if($warga->telp)
                            <a href="tel:{{ $warga->telp }}" class="btn btn-outline-primary">
                                <i class="fas fa-phone me-2"></i>
                                {{ $warga->telp }}
                            </a>
                        @endif
                        
                        @if($warga->email)
                            <a href="mailto:{{ $warga->email }}" class="btn btn-outline-success">
                                <i class="fas fa-envelope me-2"></i>
                                {{ $warga->email }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Pribadi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">No KTP</label>
                            <div class="fs-5 fw-semibold">
                                {{ $warga->no_ktp }}
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Nama Lengkap</label>
                            <div class="fs-5 fw-semibold">
                                {{ $warga->nama }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Jenis Kelamin</label>
                            <div>
                                @if($warga->jenis_kelamin == 'L')
                                    <span class="badge bg-info">
                                        <i class="fas fa-male me-1"></i> Laki-laki
                                    </span>
                                @else
                                    <span class="badge bg-pink">
                                        <i class="fas fa-female me-1"></i> Perempuan
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Agama</label>
                            <div class="fs-5">
                                <i class="fas fa-pray me-2"></i>
                                {{ $warga->agama }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted">Pekerjaan</label>
                            <div class="fs-5">
                                <i class="fas fa-briefcase me-2"></i>
                                {{ $warga->pekerjaan }}
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">
                                        <i class="fas fa-user-plus me-1"></i>
                                        Dibuat: {{ $warga->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <div>
                                    <small class="text-muted">
                                        <i class="fas fa-user-edit me-1"></i>
                                        Diupdate: {{ $warga->updated_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Cetak
                            </button>
                        </div>
                        <div>
                            <form action="{{ route('warga.destroy', $warga->warga_id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" 
                                        onclick="return confirm('Yakin menghapus data warga ini?')">
                                    <i class="fas fa-trash me-2"></i>Hapus Data
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .avatar-placeholder {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        font-weight: bold;
        color: white;
        margin-bottom: 1.5rem;
    }
    
    .badge.bg-pink {
        background-color: #e83e8c !important;
        color: white;
    }
    
    @media print {
        .page-actions, .btn, .card-footer, .no-print {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        body {
            font-size: 12pt;
        }
    }
</style>
@endpush