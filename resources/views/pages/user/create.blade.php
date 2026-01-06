@extends('layouts.admin.app')

@section('title', 'Tambah User Baru')

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('user.index') }}">Data User</a></li>
    <li class="breadcrumb-item active">Tambah User</li>
@endsection

@section('page-title', 'Tambah User Baru')
@section('page-description', 'Form untuk menambahkan user baru ke sistem')

@section('page-actions')
    <a href="{{ route('user.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>Tambah User Baru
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

                    <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama User <span class="text-danger">*</span></label>
                                    <input type="text" name="name" value="{{ old('name') }}" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="Masukkan nama lengkap" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" value="{{ old('email') }}" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           placeholder="user@example.com" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                           <!-- Kolom Kanan -->
<div class="col-lg-6">
    {{-- Foto Profil --}}
    <div class="mb-3">
        <label class="form-label">Foto Profil</label>
        <div class="card border">
            <div class="card-body text-center">
                <div class="avatar-upload mb-3">
                    <div class="avatar-preview mb-2" id="avatarPreview">
                        <div class="avatar-preview-image" 
                             style="width: 120px; height: 120px; margin: 0 auto; border-radius: 50%; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user fa-3x text-muted"></i>
                        </div>
                    </div>
                    <!-- 🎯 INI TEMPAT UPLOAD FILE -->
                    <input type="file" 
                           name="foto_profil" 
                           id="fotoProfilInput" 
                           class="form-control @error('foto_profil') is-invalid @enderror"
                           accept="image/*">
                    <!-- 🎯 END -->
                    <div class="form-text text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Ukuran maksimal 2MB. Format: JPG, PNG, GIF, WebP
                    </div>
                    @error('foto_profil')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               placeholder="Minimal 8 karakter" required
                                               id="passwordInput">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Password harus minimal 8 karakter
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               placeholder="Ulangi password" required
                                               id="passwordConfirmInput">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Role Selection -->
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Super Administrator</option>
                                    <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                    <option value="warga" {{ old('role') == 'warga' ? 'selected' : '' }}>Warga</option>
                                </select>
                                <div class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Tentukan hak akses user dalam sistem
                                </div>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Status Akun</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           role="switch" 
                                           id="is_active" 
                                           name="is_active" 
                                           value="1" 
                                           checked>
                                    <label class="form-check-label" for="is_active">
                                        Aktifkan akun user
                                    </label>
                                </div>
                                <div class="form-text text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    User dapat langsung mengakses sistem
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('user.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i> Batal
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-1"></i> Simpan User
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Card Footer -->
                <div class="card-footer bg-light">
                    <div class="alert alert-warning mb-0" role="alert">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <small>
                                    <strong>Perhatian:</strong> 
                                    <ul class="mb-0">
                                        <li>Pastikan email yang digunakan valid dan unik</li>
                                        <li>Password akan dienkripsi secara otomatis</li>
                                        <li>Super Administrator memiliki akses penuh ke sistem</li>
                                        <li>User akan langsung diverifikasi dan aktif</li>
                                    </ul>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .avatar-preview {
        position: relative;
    }
    
    .avatar-preview-image {
        border: 2px dashed #dee2e6;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .avatar-preview-image:hover {
        border-color: #0d6efd;
    }
    
    .avatar-preview-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
   
    
    .avatar-upload label {
        cursor: pointer;
        display: block;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Foto profil preview
        const fotoProfilInput = document.getElementById('fotoProfilInput');
        const avatarPreview = document.getElementById('avatarPreview');
        const previewImage = avatarPreview.querySelector('.avatar-preview-image');

        if (fotoProfilInput) {
            fotoProfilInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                
                if (file) {
                    // Validasi ukuran file
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar! Maksimal 2MB.');
                        this.value = '';
                        return;
                    }
                    
                    // Validasi tipe file
                    if (!file.type.match('image.*')) {
                        alert('Hanya file gambar yang diperbolehkan!');
                        this.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        previewImage.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
                        previewImage.style.backgroundColor = 'transparent';
                    };
                    
                    reader.readAsDataURL(file);
                } else {
                    previewImage.innerHTML = '<i class="fas fa-user fa-3x text-muted"></i>';
                    previewImage.style.backgroundColor = '#f8f9fa';
                }
            });
        }

        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');
        
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirmInput = document.getElementById('passwordConfirmInput');

        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
        }

        if (togglePasswordConfirm) {
            togglePasswordConfirm.addEventListener('click', function() {
                const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordConfirmInput.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
            });
        }

        // Form validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const name = document.querySelector('input[name="name"]').value;
                const email = document.querySelector('input[name="email"]').value;
                const password = document.querySelector('input[name="password"]').value;
                const passwordConfirm = document.querySelector('input[name="password_confirmation"]').value;
                const role = document.querySelector('select[name="role"]').value;
                
                let isValid = true;
                
                if (!name.trim()) {
                    alert('Nama user wajib diisi!');
                    isValid = false;
                }
                
                if (!email.trim()) {
                    alert('Email wajib diisi!');
                    isValid = false;
                }
                
                if (password.length < 8) {
                    alert('Password harus minimal 8 karakter!');
                    isValid = false;
                }
                
                if (password !== passwordConfirm) {
                    alert('Password dan konfirmasi password tidak cocok!');
                    isValid = false;
                }
                
                if (!role) {
                    alert('Role wajib dipilih!');
                    isValid = false;
                }
                
                if (!isValid) {
                    e.preventDefault();
                }
            });
        }
    });
</script>
@endpush