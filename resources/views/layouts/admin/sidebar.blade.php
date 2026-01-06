<nav id="sidebarMenu" class="sidebar d-lg-block bg-gray-800 text-white collapse" data-simplebar>
    <div class="sidebar-inner px-4 pt-3">
        <!-- Brand Logo -->
        <div class="sidebar-brand d-flex align-items-center justify-content-center mb-3">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('assets-admin/img/brand/light.svg') }}" height="30" alt="Logo">
            </a>
        </div>

        <!-- User Info (Mobile) -->
        <div class="user-card d-flex d-md-none align-items-center justify-content-between pb-4">
            <div class="d-flex align-items-center">
                <div class="avatar-lg me-3">
                    <img src="{{ auth()->user()->foto_profil ?? asset('assets-admin/img/team/profile-picture-3.jpg') }}" 
                         class="card-img-top rounded-circle border-white" alt="User">
                </div>
                <div class="d-block">
                    <h2 class="h6 mb-1">Hi, {{ Auth::user()->name ?? 'User' }}</h2>
                    <span class="badge bg-{{ Auth::user()->role_label['class'] ?? 'secondary' }}">
                        {{ Auth::user()->role_label['text'] ?? 'User' }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Menu Items -->
        <ul class="nav flex-column pt-3 pt-md-0">
            <!-- Dashboard -->
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                            <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Dashboard</span>
                </a>
            </li>

            <!-- Menu User (Untuk Superadmin dan Admin) - TANPA DROPDOWN -->
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
            <!-- Daftar User -->
            <li class="nav-item {{ request()->routeIs('user.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('user.index') }}">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Daftar User</span>
                </a>
            </li>
            
            <!-- Tambah User -->
            <li class="nav-item {{ request()->routeIs('user.create') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('user.create') }}">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Tambah User</span>
                </a>
            </li>
            @endif

            <!-- Menu Master Data (Superadmin only) - TANPA DROPDOWN -->
            @if(auth()->user()->isSuperAdmin())
            <!-- Jenis Surat -->
            <li class="nav-item {{ request()->routeIs('jenis-surat.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('jenis-surat.index') }}">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Jenis Surat</span>
                </a>
            </li>
            @endif

            <!-- Menu Data Warga (Admin/Petugas) -->
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas() || auth()->user()->isAdmin())
            <li class="nav-item {{ request()->routeIs('warga.*') ? 'active' : '' }}">
                <a href="{{ route('warga.index') }}" class="nav-link">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 3.75l-.75.75M3.75 15.75l.75.75m0-7.5l-.75.75m14.25 0l.75.75"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Data Warga</span>
                </a>
            </li>
            @endif

            <!-- Menu Permohonan Surat - TANPA DROPDOWN -->
            <!-- Untuk Warga: Permohonan Saya -->
            @if(auth()->user()->isWarga())
            <li class="nav-item {{ request()->routeIs('permohonan-saya.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('permohonan-saya.index') }}">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Permohonan Saya</span>
                </a>
            </li>
            
            <!-- Ajukan Permohonan Baru -->
            <li class="nav-item {{ request()->routeIs('permohonan-surat.create') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('permohonan-surat.create') }}">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Ajukan Baru</span>
                </a>
            </li>
            @endif

            <!-- Untuk Admin/Petugas: Semua Permohonan -->
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas() || auth()->user()->isAdmin())
            <li class="nav-item {{ request()->routeIs('permohonan-surat.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('permohonan-surat.index') }}">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Semua Permohonan</span>
                </a>
            </li>
            @endif

            <!-- Berkas Persyaratan (Admin/Petugas) -->
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isPetugas() || auth()->user()->isAdmin())
            <li class="nav-item {{ request()->routeIs('berkas-persyaratan.index') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('berkas-persyaratan.index') }}">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Berkas Persyaratan</span>
                </a>
            </li>
            @endif

            <!-- Riwayat Status -->
            <li class="nav-item {{ request()->routeIs('riwayat-status.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('riwayat-status.index') }}">
                    <span class="sidebar-icon">
                        <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </span>
                    <span class="sidebar-text">Riwayat Status</span>
                </a>
            </li>

            <!-- Logout -->
            <li class="nav-item">
                <form method="POST" action="{{ route('auth.logout') }}" id="logout-form">
                    @csrf
                    <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                        <span class="sidebar-icon">
                            <svg class="icon icon-xs me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                        </span>
                        <span class="sidebar-text">Keluar</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>

<style>
.sidebar {
    min-height: 100vh;
    background: linear-gradient(180deg, #2d3748 0%, #1a202c 100%);
}
.sidebar-brand img {
    filter: brightness(0) invert(1);
}
.nav-link {
    color: #cbd5e0;
    transition: all 0.3s;
    border-radius: 0.375rem;
    margin: 0.125rem 0;
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
}
.nav-link:hover {
    color: #fff;
    background-color: rgba(255, 255, 255, 0.1);
}
.nav-link.active {
    color: #fff;
    background-color: #4299e1;
}
.nav-link.active .sidebar-icon svg {
    color: #fff;
}
.sidebar-icon {
    width: 20px;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
}
.sidebar-icon svg {
    color: #a0aec0;
    width: 16px;
    height: 16px;
}
.nav-link.active .sidebar-icon svg {
    color: #fff;
}
.sidebar-text {
    margin-left: 12px;
    font-size: 0.875rem;
}
.badge {
    font-size: 0.7rem;
    padding: 0.25rem 0.5rem;
}
.avatar-lg {
    width: 56px;
    height: 56px;
}
.avatar-lg img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.nav-item {
    margin-bottom: 2px;
}
#logout-form button {
    width: 100%;
    text-align: left;
    padding: 0.75rem 1rem;
}
#logout-form button:hover {
    background-color: rgba(220, 53, 69, 0.1);
    color: #fff;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Logout confirmation
    const logoutForm = document.getElementById('logout-form');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin keluar?')) {
                e.preventDefault();
            }
        });
    }

    // Highlight active menu
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link[href]');
    
    navLinks.forEach(link => {
        const linkPath = link.getAttribute('href');
        if (currentPath === linkPath || currentPath.startsWith(linkPath + '/')) {
            link.classList.add('active');
            link.closest('.nav-item').classList.add('active');
        }
    });
});
</script>