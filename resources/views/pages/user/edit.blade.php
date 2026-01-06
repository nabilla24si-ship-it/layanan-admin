@extends('layouts.admin.app')

@section('title', 'Edit User - ' . $user->name)

@section('breadcrumb-items')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('user.index') }}">Data User</a></li>
    <li class="breadcrumb-item active">Edit User</li>
@endsection

@section('page-title', 'Edit User - ' . $user->name)
@section('page-description', 'Perbarui informasi user')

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
                        <i class="fas fa-user-edit me-2"></i>Edit User - {{ $user->name }}
                    </h5>
                </div>

                <div class="card-body">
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

                    <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama User <span class="text-danger">*</span></label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           placeholder="Masukkan nama lengkap" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" 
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
                                                     @if($user->foto_profil && !str_contains($user->foto_profil, 'api.dicebear'))
    <img src="{{ $user->foto_profil }}"  {{-- ✅ SUDAH FULL URL DARI ACCESSOR --}}
         alt="{{ $user->name }}" 
         style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
@else
    <i class="fas fa-user fa-3x text-muted"></i>
@endif
                                                    </div>
                                                </div>
                                                <input type="file" 
                                                       name="foto_profil" 
                                                       id="fotoProfilInput" 
                                                       class="form-control @error('foto_profil') is-invalid @enderror"
                                                       accept="image/*">
                                                <div class="form-text text-muted">
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    Ukuran maksimal 2MB. Format: JPG, PNG, GIF, WebP
                                                    @if($user->foto_profil)
                                                        <br>
                                                        <a href="javascript:void(0);" onclick="hapusFotoProfil()" class="text-danger">
                                                            <i class="fas fa-trash me-1"></i>Hapus foto profil
                                                        </a>
                                                    @endif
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
                                    <label class="form-label">Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" name="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               placeholder="Kosongkan jika tidak ingin mengubah"
                                               id="passwordInput">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Biarkan kosong jika tidak ingin mengubah password
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <div class="input-group">
                                        <input type="password" name="password_confirmation" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               placeholder="Konfirmasi password baru"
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
                                    <option value="superadmin" {{ old('role', $user->role) == 'superadmin' ? 'selected' : '' }}>Super Administrator</option>
                                    <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                    <option value="warga" {{ old('role', $user->role) == 'warga' ? 'selected' : '' }}>Warga</option>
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
                                           {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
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
                                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Card Footer dengan info user -->
                <div class="card-footer bg-light">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-id-card me-1"></i>
                                ID User: <strong>#{{ $user->id }}</strong>
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                Dibuat: {{ $user->created_at->format('d/m/Y H:i') }} |
                                Diupdate: {{ $user->updated_at->format('d/m/Y H:i') }}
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
    
    /* .avatar-upload input[type="file"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    } */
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
                    // Jika file kosong, tampilkan foto lama
                    @if($user->foto_profil)
                        previewImage.innerHTML = `<img src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
                    @else
                        previewImage.innerHTML = '<i class="fas fa-user fa-3x text-muted"></i>';
                        previewImage.style.backgroundColor = '#f8f9fa';
                    @endif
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
    });

    // Fungsi untuk hapus foto profil
    function hapusFotoProfil() {
        if (confirm('Yakin ingin menghapus foto profil?')) {
            // Tambahkan input hidden untuk menandai hapus foto
            const form = document.querySelector('form');
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'hapus_foto_profil';
            input.value = '1';
            form.appendChild(input);
            
            // Update preview
            const previewImage = document.querySelector('.avatar-preview-image');
            previewImage.innerHTML = '<i class="fas fa-user fa-3x text-muted"></i>';
            previewImage.style.backgroundColor = '#f8f9fa';
            
            // Reset file input
            const fotoProfilInput = document.getElementById('fotoProfilInput');
            fotoProfilInput.value = '';
        }
    }
</script>
@endpush