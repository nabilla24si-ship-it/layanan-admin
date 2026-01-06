@extends('layouts.admin.app')

@section('title', 'Detail User - ' . $user->name)

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body text-center">
               @if($user->foto_profil && !str_contains($user->foto_profil, 'api.dicebear'))
    <img src="{{ $user->foto_profil }}"  {{-- ✅ SUDAH FULL URL --}}
         alt="{{ $user->name }}" 
         class="rounded-circle mb-3"
         style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #dee2e6;">
@else
    <div class="avatar-initial bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3 mx-auto" 
         style="width: 150px; height: 150px; font-size: 48px;">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
@endif
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->email }}</p>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-light">
                <h6 class="mb-0">Informasi User</h6>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="30%">ID User</th>
                        <td>#{{ $user->id }}</td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>
                            <span class="badge bg-{{ $user->role == 'superadmin' ? 'danger' : ($user->role == 'petugas' ? 'warning' : 'success') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Bergabung</th>
                        <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Diupdate</th>
                        <td>{{ $user->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection