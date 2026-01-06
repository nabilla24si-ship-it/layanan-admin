@extends('layouts.auth.app')

@section('title', 'Registrasi - Sistem Layanan Surat')
@section('description', 'Daftar akun baru untuk layanan surat')

@section('content')
<div class="auth-form">
    <div class="text-center mb-4">
        <h2 class="h3 mb-3">Daftar Akun Baru</h2>
        <p class="text-muted">Lengkapi data untuk registrasi</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Registrasi gagal!</strong> 
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('auth.register.submit') }}" id="registerForm">
        @csrf
        
        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control" id="name" name="name" 
                       value="{{ old('name') }}" placeholder="Nama lengkap" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" class="form-control" id="email" name="email" 
                       value="{{ old('email') }}" placeholder="email@contoh.com" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control" id="password" name="password" 
                       placeholder="Minimal 8 karakter" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control" id="password_confirmation" 
                       name="password_confirmation" placeholder="Ulangi password" required>
            </div>
        </div>
        
        <div class="mb-3">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Semua pendaftar otomatis menjadi <strong>Petugas</strong>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 mb-3">
            <i class="fas fa-user-plus me-2"></i>Daftar
        </button>
        
        <div class="text-center">
            <p class="mb-0">Sudah punya akun? 
                <a href="{{ route('auth.index') }}" class="text-decoration-none">Login disini</a>
            </p>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto focus on name
    document.getElementById('name').focus();
});
</script>
@endsection