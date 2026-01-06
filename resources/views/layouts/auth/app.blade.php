<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Layanan Surat')</title>
    <meta name="description" content="@yield('description', 'Sistem Layanan Surat Desa Digital')">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTI1LjYgNC40SDYuNEM0LjIgNC40IDIuNCA2LjIgMi40IDguNHYxNS4yYzAgMi4yIDEuOCA0IDQgNGgxOS4yYzIuMiAwIDQtMS44IDQtNFY4LjRjMC0yLjItMS44LTQtNC00WiIgZmlsbD0iIzAwNzJDQyIvPgo8cGF0aCBkPSJNMTEuMiAxMS4yaDkuNmMxLjIgMCAyLjIgMSAyLjIgMi4ydjQuOGMwIDEuMi0xIDIuMi0yLjIgMi4yaC05LjZjLTEuMiAwLTIuMi0xLTIuMi0yLjJ2LTQuOGMwLTEuMiAxLTIuMiAyLjItMi4yWiIgZmlsbD0id2hpdGUiLz4KPHBhdGggZD0iTTE2IDIxLjZjMi4yIDAgNC0xLjggNC00cy0xLjgtNC00LTQtNCAxLjgtNCA0IDEuOCA0IDQgNFoiIGZpbGw9IiNGRkYiLz4KPC9zdmc+Cg==">

    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #0072cc;
            --secondary-color: #0056a3;
            --success-color: #28a745;
            --info-color: #17a2b8;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --office-blue: #0056a3;
            --light-blue: #e6f2ff;
            --dark-blue: #003d73;
            --module-color-1: #0072cc;
            --module-color-2: #00a8a8;
            --module-color-3: #ff6b6b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e6f2ff 0%, #cce6ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .auth-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 84, 163, 0.15);
            overflow: hidden;
            min-height: 600px;
            border: 1px solid rgba(0, 114, 204, 0.1);
        }

        .auth-left {
            background: linear-gradient(135deg, rgba(0, 114, 204, 0.95) 0%, rgba(0, 86, 163, 0.95) 100%);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSJ1cmwoI2EpIi8+CjxkZWZzPgo8cmFkaWFsR3JhZGllbnQgaWQ9ImEiIGN4PSIwIiBjeT0iMCIgcj0iMSIgZ3JhZGllbnRVbml0cz0idXNlclNwYWNlT25Vc2UiIGdyYWRpZW50VHJhbnNmb3JtPSJ0cmFuc2xhdGUoNTAgNTApIHNjYWxlKDUwKSI+CjxzdG9wIHN0b3AtY29sb3I9IiNmZmYiIHN0b3Atb3BhY2l0eT0iMC4xIi8+CjxzdG9wIG9mZnNldD0iMSIgc3RvcC1jb2xvcj0iI2ZmZiIgc3RvcC1vcGFjaXR5PSIwIi8+CjwvcmFkaWFsR3JhZGllbnQ+CjwvZGVmcz4KPC9zdmc+');
            opacity: 0.05;
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .auth-logo i {
            font-size: 4rem;
            margin-bottom: 15px;
            display: inline-block;
            background: white;
            color: var(--primary-color);
            width: 100px;
            height: 100px;
            line-height: 100px;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 86, 163, 0.3);
        }

        .auth-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .auth-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .features-list {
            list-style: none;
            padding: 0;
            margin: 40px 0;
            position: relative;
            z-index: 1;
        }

        .features-list li {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            backdrop-filter: blur(10px);
            border-left: 4px solid white;
            transition: all 0.3s ease;
        }

        .features-list li:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateX(5px);
        }

        .features-list i {
            font-size: 1.5rem;
            margin-right: 15px;
            color: white;
            background: rgba(255, 255, 255, 0.2);
            width: 50px;
            height: 50px;
            line-height: 50px;
            text-align: center;
            border-radius: 10px;
        }

        .feature-text h5 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .feature-text p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .auth-right {
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #f9fcff;
        }

        .form-container {
            max-width: 400px;
            margin: 0 auto;
            width: 100%;
        }

        /* Modul Cards */
        .modules-section {
            margin-top: 40px;
        }

        .modules-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
            color: white;
            text-align: center;
        }

        .modules-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            position: relative;
            z-index: 1;
        }

        .module-card {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .module-card:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .module-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            color: white;
        }

        .module-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: white;
            margin-bottom: 5px;
        }

        .module-desc {
            font-size: 0.75rem;
            opacity: 0.9;
            color: white;
        }

        /* Module Colors */
        .module-1 { background: rgba(0, 114, 204, 0.8); }
        .module-2 { background: rgba(0, 168, 168, 0.8); }
        .module-3 { background: rgba(255, 107, 107, 0.8); }
        .module-4 { background: rgba(108, 92, 231, 0.8); }

        /* Footer */
        .auth-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .auth-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .auth-footer a:hover {
            text-decoration: underline;
            color: var(--secondary-color);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .auth-container {
                flex-direction: column;
            }
            
            .auth-left, .auth-right {
                padding: 40px 30px;
            }
            
            .auth-left {
                order: 2;
            }
            
            .auth-right {
                order: 1;
            }
        }

        @media (max-width: 768px) {
            .modules-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            
            .auth-left, .auth-right {
                padding: 30px 20px;
            }
            
            .auth-title {
                font-size: 2rem;
            }
            
            .auth-logo i {
                width: 80px;
                height: 80px;
                line-height: 80px;
                font-size: 3rem;
            }
            
            .features-list i {
                width: 40px;
                height: 40px;
                line-height: 40px;
                font-size: 1.2rem;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .slide-in-left {
            animation: slideInLeft 0.8s ease-out;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .slide-in-right {
            animation: slideInRight 0.8s ease-out;
        }
        
        /* Form Styling */
        .form-label {
            color: var(--dark-blue);
            font-weight: 500;
        }
        
        .form-control {
            border: 1px solid #cce6ff;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(0, 114, 204, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 114, 204, 0.3);
        }
        
        .auth-divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #6c757d;
            margin: 20px 0;
        }
        
        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }
        
        .auth-divider span {
            padding: 0 15px;
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-container d-flex fade-in">
            <!-- Left Panel (Info & Features) -->
            <div class="auth-left col-lg-6 slide-in-left">
                <div class="auth-logo">
                    <i class="fas fa-file-contract"></i>
                    <h1 class="auth-title">Sistem Layanan Surat</h1>
                    <p class="auth-subtitle">Digitalisasi Pelayanan Desa</p>
                </div>

                <ul class="features-list">
                    <li>
                        <i class="fas fa-tasks"></i>
                        <div class="feature-text">
                            <h5>Permohonan Surat</h5>
                            <p>Tracking status, persyaratan, dan penandatanganan</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-comments"></i>
                        <div class="feature-text">
                            <h5>Pengaduan & Aspirasi</h5>
                            <p>Saluran komunikasi warga dengan pemerintah desa</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-database"></i>
                        <div class="feature-text">
                            <h5>Database Terintegrasi</h5>
                            <p>Data warga terkoneksi dengan sistem pelayanan</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-history"></i>
                        <div class="feature-text">
                            <h5>Riwayat Lengkap</h5>
                            <p>Histori permohonan dan status terpantau real-time</p>
                        </div>
                    </li>
                </ul>

                <!-- Section Modul Sistem -->
                <div class="modules-section">
                    <h5 class="modules-title">Modul Sistem</h5>
                    <div class="modules-container">
                        <div class="module-card module-1">
                            <div class="module-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="module-name">Jenis Surat</div>
                            <div class="module-desc">Template & persyaratan</div>
                        </div>
                        
                        <div class="module-card module-2">
                            <div class="module-icon">
                                <i class="fas fa-envelope-open-text"></i>
                            </div>
                            <div class="module-name">Permohonan</div>
                            <div class="module-desc">Pengajuan & tracking</div>
                        </div>
                        
                        <div class="module-card module-3">
                            <div class="module-icon">
                                <i class="fas fa-file-upload"></i>
                            </div>
                            <div class="module-name">Berkas Persyaratan</div>
                            <div class="module-desc">Upload & validasi</div>
                        </div>
                        
                        <div class="module-card module-4">
                            <div class="module-icon">
                                <i class="fas fa-history"></i>
                            </div>
                            <div class="module-name">Riwayat Status</div>
                            <div class="module-desc">Log proses & petugas</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel (Form) -->
            <div class="auth-right col-lg-6 slide-in-right">
                <div class="form-container">
                    <!-- Dynamic Content -->
                    @yield('content')
                    
                    <!-- Footer -->
                    <div class="auth-footer">
                        <p class="mb-2">
                            &copy; {{ date('Y') }} Sistem Layanan Surat Desa. All rights reserved.
                        </p>
                        <p class="mb-0">
                            <a href="#">Kebijakan Privasi</a> | 
                            <a href="#">Syarat Layanan</a> | 
                            <a href="#">Bantuan</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const content = document.querySelector('.form-container');
            if (content) {
                content.style.opacity = '0';
                content.style.transform = 'translateY(20px)';
                content.style.transition = 'all 0.6s ease-out';
                
                setTimeout(() => {
                    content.style.opacity = '1';
                    content.style.transform = 'translateY(0)';
                }, 300);
            }
            
            // Add animation to features and modules
            const features = document.querySelectorAll('.features-list li');
            const modules = document.querySelectorAll('.module-card');
            
            features.forEach((feature, index) => {
                feature.style.animationDelay = `${index * 0.1}s`;
            });
            
            modules.forEach((module, index) => {
                module.style.animationDelay = `${index * 0.15}s`;
            });
        });
    </script>
    
    <!-- Yield additional scripts -->
    @yield('scripts')
</body>
</html>