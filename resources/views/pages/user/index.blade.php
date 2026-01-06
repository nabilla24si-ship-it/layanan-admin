@extends('layouts.admin.app')

@section('title', 'Data User')

@section('breadcrumb-items')
    <li class="breadcrumb-item active">Data User</li>
@endsection

@section('page-title', 'Data User')
@section('page-description', 'Kelola data pengguna sistem')

@section('page-actions')
    <a href="{{ route('user.create') }}" class="btn btn-success">
        <i class="fas fa-plus me-2"></i>Tambah User
    </a>
@endsection

@section('content')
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

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-2"></i>
                <div>
                    <h6 class="mb-1">Error!</h6>
                    <p class="mb-0">{{ session('error') }}</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter dan Search -->
    <div class="card border-0 shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('user.index') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           value="{{ request('search') }}" 
                           placeholder="Cari nama atau email...">
                </div>
                
                <div class="col-md-3">
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        <option value="superadmin" {{ request('role') == 'superadmin' ? 'selected' : '' }}>Super Administrator</option>
                        <option value="petugas" {{ request('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="warga" {{ request('role') == 'warga' ? 'selected' : '' }}>Warga</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                </div>

                @if(request()->anyFilled(['search', 'role', 'status']))
                <div class="col-12 mt-2">
                    <div class="alert alert-info py-2 mb-0">
                        <small>
                            <i class="fas fa-filter me-1"></i>
                            Filter aktif: 
                            @if(request('search'))
                                <span class="badge bg-primary me-1">{{ request('search') }}</span>
                            @endif
                            @if(request('role'))
                                <span class="badge bg-primary me-1">{{ ucfirst(request('role')) }}</span>
                            @endif
                            @if(request('status'))
                                <span class="badge bg-primary me-1">{{ ucfirst(request('status')) }}</span>
                            @endif
                            <a href="{{ route('user.index') }}" class="text-danger ms-2">
                                <i class="fas fa-times me-1"></i>Hapus filter
                            </a>
                        </small>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- User Table -->
    <div class="card border-0 shadow">
        <div class="card-header bg-light">
            <h6 class="mb-0">Daftar User</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Foto Profil</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                            <td>
                                <div class="avatar-sm me-3">
                               @if($user->foto_profil && !str_contains($user->foto_profil, 'api.dicebear'))
    <img src="{{ $user->foto_profil }}"  {{-- ✅ SUDAH FULL URL --}}
         alt="{{ $user->name }}" 
         class="rounded-circle"
         style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #dee2e6;">
@else
    <div class="avatar-initial bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
         style="width: 40px; height: 40px;">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
@endif
                                  
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $user->name }}</strong>
                                    @if($user->id === auth()->id())
                                        <span class="badge bg-info ms-1">Anda</span>
                                    @endif
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @php
                                    $roleColors = [
                                        'superadmin' => 'danger',
                                        'petugas' => 'warning',
                                        'warga' => 'success'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $roleColors[$user->role] ?? 'secondary' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">{{ $user->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('user.show', $user->id) }}" 
                                       class="btn btn-info" 
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    <a href="{{ route('user.edit', $user->id) }}" 
                                       class="btn btn-warning" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger" 
                                                title="Hapus"
                                                onclick="return confirm('Yakin hapus user {{ $user->name }}?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-3x mb-3"></i>
                                    <h5>Tidak ada data user</h5>
                                    <p>Mulai dengan menambahkan user baru</p>
                                    <a href="{{ route('user.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>Tambah User
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
                    <small class="text-muted">
                        Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} user
                    </small>
                </div>
                <div>
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .avatar-initial {
        font-weight: 600;
        font-size: 16px;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
    
    .avatar-sm img {
        transition: transform 0.3s ease;
    }
    
    .avatar-sm img:hover {
        transform: scale(1.1);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto submit search dengan delay
        let searchTimer;
        const searchInput = document.querySelector('input[name="search"]');
        
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    this.form.submit();
                }, 500);
            });
        }

        // Confirmation untuk delete
        const deleteForms = document.querySelectorAll('form[action*="user.destroy"]');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Yakin ingin menghapus user ini?')) {
                    e.preventDefault();
                }
            });
        });

        // Zoom foto profil saat hover
        const avatarImages = document.querySelectorAll('.avatar-sm img');
        avatarImages.forEach(img => {
            img.addEventListener('mouseenter', function() {
                const tooltip = document.createElement('div');
                tooltip.className = 'custom-tooltip';
                tooltip.innerHTML = `<img src="${this.src}" alt="${this.alt}" style="width: 150px; height: 150px; border-radius: 8px; border: 3px solid white; box-shadow: 0 4px 20px rgba(0,0,0,0.2);">`;
                
                document.body.appendChild(tooltip);
                
                const rect = this.getBoundingClientRect();
                tooltip.style.position = 'fixed';
                tooltip.style.left = (rect.left + window.scrollX) + 'px';
                tooltip.style.top = (rect.top + window.scrollY - 160) + 'px';
                tooltip.style.zIndex = '9999';
            });
            
            img.addEventListener('mouseleave', function() {
                const tooltips = document.querySelectorAll('.custom-tooltip');
                tooltips.forEach(tooltip => tooltip.remove());
            });
        });
    });
</script>
@endpush