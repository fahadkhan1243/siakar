<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['title']; ?></title>
    <!-- Google Font: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --emerald-teal: #0c3336;
            --emerald-bright: #10b981;
            --emerald-hover: #059669;
            --navy-dark: #0f172a;
            --light-cream: #f8fafc;
            --gray-subtle: #f1f5f9;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --navbar-height: 65px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-cream);
            color: var(--text-main);
            height: 100vh;
            margin: 0;
            overflow: hidden; /* Mencegah scrollbar pada body */
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR PREMIUM */
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            height: var(--navbar-height);
            padding: 0;
            display: flex;
            align-items: center;
            z-index: 1000;
        }

        .navbar-brand-logo {
            height: 32px;
            width: auto;
            margin-right: 8px;
        }

        .navbar-brand-text {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 1.2px;
            color: var(--navy-dark);
            text-transform: uppercase;
        }

        .navbar-brand-text span {
            color: var(--emerald-bright);
        }

        .nav-link-custom {
            font-weight: 500;
            color: var(--text-muted);
            padding: 6px 14px !important;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            color: var(--navy-dark);
        }

        .nav-link-custom.btn-login-tab {
            background-color: #e2e8f0;
            border-radius: 20px;
            color: var(--navy-dark);
            padding: 6px 20px !important;
        }

        .nav-link-custom.btn-login-tab.active {
            background-color: var(--emerald-teal);
            color: #ffffff;
        }

        /* VIEWPORT SLIDE-UP WRAPPER */
        .viewports-container {
            position: relative;
            flex: 1;
            width: 100%;
            height: calc(100vh - var(--navbar-height));
            overflow: hidden;
            background-color: var(--light-cream);
        }

        /* PANEL SPLIT UTUH YANG AKAN TRANSISI NAIK SECARA BERSAMAAN */
        .split-viewport-panel {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            opacity: 0;
            transform: translateY(100%); /* Siap meluncur dari bawah ke atas */
            pointer-events: none;
            transition: transform 0.85s cubic-bezier(0.16, 1, 0.3, 1), 
                        opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 1;
        }

        /* Panel yang sedang aktif tertampil di layar */
        .split-viewport-panel.panel-active {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
            z-index: 10;
        }

        /* Panel yang keluar meluncur naik ke atas layar */
        .split-viewport-panel.panel-exit {
            opacity: 0;
            transform: translateY(-100%);
            pointer-events: none;
        }

        /* SISI KIRI: BRANDING HERO BANNER (DIBESARKAN 15-20%) */
        .hero-brand-side {
            background: linear-gradient(135deg, #051a1c 0%, var(--emerald-teal) 100%);
            padding: 40px 70px; /* Ditambahkan padding horizontal */
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .hero-title {
            font-size: 2.6rem; /* Naik dari 2.2rem (Besar & Tegas) */
            font-weight: 850;
            line-height: 1.25;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }

        .hero-desc {
            font-size: 1.05rem; /* Naik dari 0.95rem */
            color: #a7f3d0;
            font-weight: 300;
            line-height: 1.6;
            max-width: 540px;
            margin-bottom: 30px;
        }

        /* INFOGRAFIS VECTOR (DIBESARKAN) */
        .infographic-wrapper {
            width: 100%;
            max-width: 450px; /* Naik dari 380px (Besar & Proporsional) */
            margin-top: 15px;
        }

        /* SISI KANAN: KARTU FORM LOGIN / INFO */
        .form-workspace-side {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background-color: var(--light-cream);
            overflow-y: auto; /* Antisipasi jika layar sangat pendek */
        }

        /* KARTU UTAMA */
        .card-container {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(226, 232, 240, 0.8);
            padding: 30px;
            width: 100%;
            max-width: 440px;
        }

        .card-logo-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 20px;
        }

        .card-logo-img {
            height: 55px;
            width: auto;
            margin-bottom: 8px;
            object-fit: contain;
        }

        .card-subtitle-text {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            text-align: center;
        }

        /* ROLE SWITCHER PILL BUTTONS */
        .role-switcher {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background-color: var(--gray-subtle);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 15px;
        }

        .role-btn {
            border: none;
            background: transparent;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 8px 0;
            border-radius: 6px;
            color: var(--text-muted);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .role-btn.role-active {
            background-color: var(--navy-dark);
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(15, 23, 42, 0.12);
        }

        /* BANNER KREDENSIAL DEMO */
        .demo-credential-box {
            background-color: #f0fdf4;
            border: 1px dashed rgba(16, 185, 129, 0.3);
            border-radius: 10px;
            padding: 8px 12px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 0.78rem;
            color: #15803d;
        }

        /* FORM CONTROLS */
        .form-group-custom {
            margin-bottom: 15px;
        }

        .label-custom {
            font-weight: 600;
            font-size: 0.8rem;
            color: var(--text-main);
            margin-bottom: 6px;
            display: block;
        }

        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .field-custom {
            width: 100%;
            background-color: var(--gray-subtle);
            border: 1.5px solid transparent;
            border-radius: 10px;
            padding: 10px 14px 10px 38px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--navy-dark);
            transition: all 0.25s ease;
        }

        .field-custom:focus {
            border-color: var(--emerald-bright);
            background-color: #ffffff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .field-custom-pass {
            padding-right: 38px;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            color: #94a3b8;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
        }

        /* TOMBOL MASUK */
        .btn-submit-login {
            background-color: var(--emerald-teal);
            border: none;
            width: 100%;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 11px;
            border-radius: 10px;
            transition: all 0.25s ease;
            margin-top: 5px;
            letter-spacing: 0.5px;
        }

        .btn-submit-login:hover {
            background-color: #051a1c;
            transform: translateY(-1.5px);
            box-shadow: 0 5px 12px rgba(12, 51, 54, 0.2);
        }

        .custom-error-alert {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.8rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* TENTANG & KONTAK STYLING */
        .info-header {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--navy-dark);
            margin-bottom: 8px;
            border-bottom: 2.5px solid var(--emerald-bright);
            padding-bottom: 6px;
            display: inline-block;
        }

        .feature-item {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
            border-radius: 10px;
            padding: 8px;
            transition: all 0.25s ease;
            text-decoration: none;
        }

        /* Hover efek khusus untuk item tautan kontak */
        a.feature-item:hover {
            background-color: var(--gray-subtle);
            transform: translateX(5px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }

        .feature-icon-box {
            background-color: rgba(16, 185, 129, 0.08);
            color: var(--emerald-bright);
            min-width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }

        .feature-text {
            font-size: 0.78rem;
            line-height: 1.4;
            color: var(--text-main);
        }

        /* ==============================================================================
        -- OPTIMALISASI LAYAR LAPTOP PADA ZOOM 100% (TINGGI LAYAR DI BAWAH 750PX)
        -- ============================================================================== */
        @media (max-height: 750px) and (min-width: 992px) {
            .hero-brand-side {
                padding: 30px 50px;
            }
            .hero-title {
                font-size: 2.1rem; /* Tetap disesuaikan agar tidak overflow harian */
                margin-bottom: 10px;
            }
            .hero-desc {
                font-size: 0.95rem;
                margin-bottom: 18px;
                line-height: 1.5;
            }
            .infographic-wrapper {
                max-width: 380px; /* Skala laptop proporsional */
            }
            .form-workspace-side {
                padding: 20px;
            }
            .card-container {
                padding: 20px 24px;
                max-width: 390px;
            }
            .card-logo-header {
                margin-bottom: 12px;
            }
            .card-logo-img {
                height: 42px;
                margin-bottom: 4px;
            }
            .role-switcher {
                margin-bottom: 10px;
            }
            .role-btn {
                padding: 6px 0;
                font-size: 0.75rem;
            }
            .demo-credential-box {
                margin-bottom: 10px;
                padding: 6px 10px;
                font-size: 0.72rem;
            }
            .form-group-custom {
                margin-bottom: 10px;
            }
            .label-custom {
                font-size: 0.75rem;
                margin-bottom: 4px;
            }
            .field-custom {
                padding: 8px 12px 8px 34px;
                font-size: 0.8rem;
            }
            .input-icon {
                left: 12px;
                font-size: 0.8rem;
            }
            .btn-submit-login {
                padding: 9px;
                font-size: 0.82rem;
            }
            .info-header {
                font-size: 1.15rem;
                margin-bottom: 6px;
            }
            .feature-item {
                margin-bottom: 8px;
                padding: 6px;
            }
        }

        /* RESPONSIVE LAYAR HP & TABLET (COLLAPSE SPLIT LAYOUT) */
        @media (max-width: 991px) {
            .split-viewport-panel {
                grid-template-columns: 1fr;
            }
            .hero-brand-side {
                display: none; /* Sembunyikan panel kiri agar form login fokus di HP */
            }
            .form-workspace-side {
                padding: 20px;
            }
            .card-container {
                padding: 24px;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- NAVBAR ATAS -->
    <nav class="navbar navbar-custom">
        <div class="container px-4">
            <div class="d-flex align-items-center">
                <!-- Pemuatan Gambar Logo Utama SIAKAR dengan Fallback SVG -->
                <img src="<?= BASEURL; ?>/../logo siakar.png" 
                     onerror="this.style.display='none'; document.getElementById('navbar-svg-fallback').style.display='block';" 
                     class="navbar-brand-logo" 
                     alt="Logo SIAKAR">
                
                <!-- SVG Cadangan jika gambar logo gagal dimuat -->
                <svg id="navbar-svg-fallback" width="32" height="32" viewBox="0 0 100 100" class="me-2" style="display:none;" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="45" fill="none" stroke="#0c3336" stroke-width="8"/>
                    <circle cx="45" cy="40" r="15" fill="#0c3336"/>
                    <path d="M20 75 C 20 55, 70 55, 70 75" fill="#0c3336"/>
                    <rect x="52" y="32" width="28" height="35" rx="4" fill="#10b981"/>
                    <circle cx="66" cy="45" r="5" fill="#ffffff"/>
                    <path d="M58 55 L 63 60 L 74 50" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round"/>
                </svg>
                <a class="navbar-brand-text text-decoration-none" href="#">SIA<span>KAR</span></a>
            </div>
            
            <div class="ms-auto">
                <ul class="nav gap-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom btn-login-tab active" id="nav-login" href="javascript:void(0)" onclick="switchPanel('login')">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" id="nav-tentang" href="javascript:void(0)" onclick="switchPanel('tentang')">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" id="nav-kontak" href="javascript:void(0)" onclick="switchPanel('kontak')">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- WRAPPER VIEWPORTS UTAMA -->
    <div class="viewports-container">
        
        <!-- ======================= PANEL 1: VIEWPORT LOGIN ======================= -->
        <div class="split-viewport-panel panel-active" id="panel-login">
            
            <!-- Sisi Kiri: Branding & Infografis (DIBESARKAN) -->
            <div class="hero-brand-side">
                <div class="d-flex align-items-center mb-3">
                    <svg width="45" height="45" viewBox="0 0 120 120" class="me-2" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="60" cy="60" r="55" fill="none" stroke="#10b981" stroke-width="8"/>
                        <circle cx="54" cy="48" r="18" fill="#10b981"/>
                        <path d="M24 90 C 24 66, 84 66, 84 90" fill="#10b981"/>
                        <rect x="62" y="38" width="34" height="42" rx="5" fill="#ffffff"/>
                        <path d="M69 65 L 75 71 L 87 59" fill="none" stroke="#0c3336" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <h2 class="mb-0 fw-bold tracking-wide" style="color: #ffffff; font-size: 1.75rem;">SIAKAR</h2>
                </div>
                
                <h1 class="hero-title">Sistem Informasi<br>Presensi Karyawan</h1>
                <p class="hero-desc">
                    Platform pintar pencatatan kehadiran, pengajuan izin dinas, dan audit laporan pegawai real-time berbasis arsitektur MVC Native.
                </p>

                <!-- Infografis Presisi Tinggi (DIBESARKAN 15-20%) -->
                <div class="infographic-wrapper">
                    <svg width="100%" height="190" viewBox="0 0 400 180" xmlns="http://www.w3.org/2000/svg">
                        <!-- Lingkaran tengah diperbesar -->
                        <circle cx="200" cy="90" r="55" fill="#061e20" stroke="#10b981" stroke-width="2.5" stroke-dasharray="6,4"/>
                        <path d="M190 94 L 196 100 L 210 86" fill="none" stroke="#10b981" stroke-width="6" stroke-linecap="round"/>
                        <circle cx="200" cy="90" r="70" fill="none" stroke="rgba(16,185,129,0.18)" stroke-width="1.2"/>
                        <circle cx="200" cy="90" r="90" fill="none" stroke="rgba(16,185,129,0.1)" stroke-width="1"/>
                        
                        <!-- Badge 08:00 AM diperbesar -->
                        <rect x="30" y="30" width="95" height="34" rx="17" fill="#072022" stroke="rgba(16, 185, 129, 0.45)"/>
                        <circle cx="48" cy="47" r="5" fill="#eab308"/>
                        <text x="60" y="52" fill="#ffffff" font-size="11.5" font-weight="600" font-family="Poppins">08:00 AM</text>
                        <path d="M125 47 Q 155 47 165 70" fill="none" stroke="rgba(16,185,129,0.25)" stroke-width="1" stroke-dasharray="3,3"/>

                        <!-- Badge 100% Valid diperbesar -->
                        <rect x="275" y="30" width="95" height="34" rx="17" fill="#072022" stroke="rgba(16, 185, 129, 0.45)"/>
                        <circle cx="292" cy="47" r="5" fill="#10b981"/>
                        <text x="304" y="52" fill="#ffffff" font-size="11.5" font-weight="600" font-family="Poppins">100% Valid</text>
                        <path d="M275 47 Q 245 47 235 70" fill="none" stroke="rgba(16,185,129,0.25)" stroke-width="1" stroke-dasharray="3,3"/>

                        <!-- Badge PDO Secure diperbesar -->
                        <rect x="245" y="125" width="100" height="34" rx="17" fill="#072022" stroke="rgba(16, 185, 129, 0.45)"/>
                        <circle cx="262" cy="142" r="5" fill="#38bdf8"/>
                        <text x="274" y="147" fill="#ffffff" font-size="11.5" font-weight="600" font-family="Poppins">PDO Secure</text>
                        <path d="M245 142 Q 225 142 215 120" fill="none" stroke="rgba(16,185,129,0.25)" stroke-width="1" stroke-dasharray="3,3"/>
                    </svg>
                </div>
            </div>

            <!-- Sisi Kanan: Form Inputs Login -->
            <div class="form-workspace-side">
                <div class="card-container">
                    <div class="card-logo-header">
                        <img src="<?= BASEURL; ?>/../logo siakar.png" 
                             onerror="this.style.display='none'; document.getElementById('card-svg-fallback').style.display='block';" 
                             class="card-logo-img" 
                             alt="Logo SIAKAR">
                        
                        <svg id="card-svg-fallback" width="55" height="55" viewBox="0 0 100 100" style="display:none;" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="50" cy="50" r="45" fill="none" stroke="#0c3336" stroke-width="8"/>
                            <circle cx="45" cy="40" r="15" fill="#0c3336"/>
                            <path d="M20 75 C 20 55, 70 55, 70 75" fill="#0c3336"/>
                            <rect x="52" y="32" width="28" height="35" rx="4" fill="#10b981"/>
                            <circle cx="66" cy="45" r="5" fill="#ffffff"/>
                        </svg>
                        
                        <h5 class="fw-bold mb-0 mt-1 text-dark">SIAKAR</h5>
                        <div class="card-subtitle-text">Sistem Informasi Presensi Karyawan</div>
                    </div>

                    <!-- Switcher Role Karyawan / Admin -->
                    <div class="role-switcher">
                        <button type="button" class="role-btn role-active" id="btn-role-admin" onclick="selectRole('Admin')">
                            <i class="fa-solid fa-user-shield"></i> Admin
                        </button>
                        <button type="button" class="role-btn" id="btn-role-karyawan" onclick="selectRole('Karyawan')">
                            <i class="fa-solid fa-users"></i> Karyawan
                        </button>
                    </div>

                    <!-- Info Akun Demo -->
                    <div class="demo-credential-box" id="demo-box">
                        User: <strong id="demo-user">admin</strong> &nbsp;|&nbsp; Sandi: <strong id="demo-pass">admin123</strong>
                    </div>

                    <?php if(!empty($data['error'])) : ?>
                        <div class="custom-error-alert" role="alert">
                            <i class="fa-solid fa-circle-exclamation fs-6"></i>
                            <div><?= $data['error']; ?></div>
                        </div>
                    <?php endif; ?>

                    <!-- Form Autentikasi -->
                    <form action="<?= BASEURL; ?>/auth/login" method="POST">
                        <div class="form-group-custom">
                            <label for="username" class="label-custom">Nama Pengguna (Username)</label>
                            <div class="input-group-custom">
                                <i class="fa-solid fa-user input-icon"></i>
                                <input type="text" class="field-custom" id="username" name="username" placeholder="Contoh: admin atau karyawan" required autocomplete="off">
                            </div>
                        </div>

                        <div class="form-group-custom">
                            <label for="password" class="label-custom">Kata Sandi (Password)</label>
                            <div class="input-group-custom">
                                <i class="fa-solid fa-lock input-icon"></i>
                                <input type="password" class="field-custom field-custom-pass" id="password" name="password" placeholder="Masukkan kata sandi..." required>
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility()">
                                    <i class="fa-solid fa-eye" id="password-toggle-icon"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit-login">
                            Masuk <i class="fa-solid fa-arrow-right-to-bracket ms-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ======================= PANEL 2: VIEWPORT TENTANG ======================= -->
        <div class="split-viewport-panel" id="panel-tentang">
            
            <!-- Sisi Kiri: Branding Tentang (DIBESARKAN) -->
            <div class="hero-brand-side" style="background: linear-gradient(135deg, #051a1c 0%, #115e59 100%);">
                <div class="d-flex align-items-center mb-3">
                    <i class="fa-solid fa-circle-info fa-2.5x me-2 text-emerald-bright" style="font-size: 2rem;"></i>
                    <h3 class="mb-0 fw-bold tracking-wide" style="color: #ffffff; font-size: 1.75rem;">TENTANG SISTEM</h3>
                </div>
                <h1 class="hero-title">Inovasi Presensi<br>Karyawan Online</h1>
                <p class="hero-desc">
                    Mewujudkan sistem administrasi perkantoran modern yang mengedepankan akurasi, validitas waktu, dan analisis pelaporan harian instansi.
                </p>
            </div>

            <!-- Sisi Kanan: Konten Tentang -->
            <div class="form-workspace-side">
                <div class="card-container">
                    <h5 class="info-header">Fitur Unggulan</h5>
                    <p class="text-muted small mb-3">
                        SIAKAR dirancang tangguh dengan mengutamakan performa pemrosesan data berbasis native OOP.
                    </p>

                    <div class="feature-item">
                        <div class="feature-icon-box">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.8rem;">Sinkronisasi Waktu Server</h6>
                            <p class="feature-text text-muted mb-0">Mencegah kecurangan waktu absen dengan pelacak waktu server.</p>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon-box">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.8rem;">Automasi Dispensasi</h6>
                            <p class="feature-text text-muted mb-0">Pencatatan langsung pada tabel absensi harian jika pengajuan perizinan disetujui Admin.</p>
                        </div>
                    </div>

                    <!-- Visualisasi Tren Kehadiran -->
                    <div class="feature-item">
                        <div class="feature-icon-box" style="background-color: rgba(56, 189, 248, 0.1); color: #38bdf8;">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.8rem;">Visualisasi Tren Kehadiran</h6>
                            <p class="feature-text text-muted mb-0">Visualisasi statistik modern Chart.js yang memudahkan pelacakan kehadiran bulanan karyawan.</p>
                        </div>
                    </div>

                    <button class="btn-submit-login mt-2" onclick="switchPanel('login')">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali Ke Login
                    </button>
                </div>
            </div>
        </div>

        <!-- ======================= PANEL 3: VIEWPORT KONTAK ======================= -->
        <div class="split-viewport-panel" id="panel-kontak">
            
            <!-- Sisi Kiri: Branding Kontak (DIBESARKAN) -->
            <div class="hero-brand-side" style="background: linear-gradient(135deg, #051a1c 0%, #064e3b 100%);">
                <div class="d-flex align-items-center mb-3">
                    <i class="fa-solid fa-headset fa-2.5x me-2 text-emerald-bright" style="font-size: 2rem;"></i>
                    <h3 class="mb-0 fw-bold tracking-wide" style="color: #ffffff; font-size: 1.75rem;">PUSAT BANTUAN</h3>
                </div>
                <h1 class="hero-title">Siap Melayani<br>Kendala Pengguna</h1>
                <p class="hero-desc">
                    Silakan hubungi tim administrator atau bagian kepegawaian jika Anda memiliki pertanyaan seputar hak akses dan integrasi akun pegawai.
                </p>
            </div>

            <!-- Sisi Kanan: Konten Kontak -->
            <div class="form-workspace-side">
                <div class="card-container">
                    <h5 class="info-header">Saluran Bantuan</h5>
                    <p class="text-muted small mb-3">
                        Klik pada salah satu media bantuan di bawah ini untuk terhubung secara instan.
                    </p>

                    <!-- Gmail, WhatsApp, dan Google Maps clickable -->
                    
                    <!-- 1. GMAIL (Clickable) -->
                    <a href="mailto:fahatk10@gmail.com?subject=Bantuan%20Sistem%20SIAKAR" class="feature-item text-decoration-none">
                        <div class="feature-icon-box" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.8rem;">Gmail Resmi</h6>
                            <p class="feature-text text-muted mb-0">fahatk10@gmail.com</p>
                        </div>
                    </a>

                    <!-- 2. WHATSAPP (Clickable) -->
                    <a href="https://wa.me/6289521443527?text=Halo%20Admin%20SIAKAR,%20saya%20karyawan%20butuh%20bantuan%20terkait%20sistem%20absensi." 
                       target="_blank" 
                       class="feature-item text-decoration-none">
                        <div class="feature-icon-box" style="background-color: rgba(34, 197, 94, 0.08); color: #22c55e;">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.8rem;">WhatsApp Support</h6>
                            <p class="feature-text text-muted mb-0">+62 895-2144-3527</p>
                        </div>
                    </a>

                    <!-- 3. GOOGLE MAPS (Clickable) -->
                    <a href="https://maps.app.goo.gl/fdrBcSnjCFnnHhV9A" 
                       target="_blank" 
                       class="feature-item text-decoration-none">
                        <div class="feature-icon-box" style="background-color: rgba(59, 130, 246, 0.08); color: #3b82f6;">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.8rem;">Google Maps Kantor</h6>
                            <p class="feature-text text-muted mb-0">Universitas STEKOM Ungaran</p>
                        </div>
                    </a>

                    <button class="btn-submit-login mt-2" onclick="switchPanel('login')">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali Ke Login
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- LOGIKA UTAMA SINKRONISASI DAN TRANSISI SLIDE-UP NAIK -->
    <script>
        // 1. Tampilkan atau Sembunyikan Password
        function togglePasswordVisibility() {
            const passwordField = document.getElementById('password');
            const toggleIcon = document.getElementById('password-toggle-icon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // 2. Pemilihan Role untuk Demostrasi Akun
        function selectRole(role) {
            const btnAdmin = document.getElementById('btn-role-admin');
            const btnKaryawan = document.getElementById('btn-role-karyawan');
            const demoUser = document.getElementById('demo-user');
            const demoPass = document.getElementById('demo-pass');
            const usernameInput = document.getElementById('username');
            
            if (role === 'Admin') {
                btnAdmin.classList.add('role-active');
                btnKaryawan.classList.remove('role-active');
                demoUser.textContent = 'admin';
                demoPass.textContent = 'admin123';
                usernameInput.placeholder = 'Contoh: admin';
            } else {
                btnAdmin.classList.remove('role-active');
                btnKaryawan.classList.add('role-active');
                demoUser.textContent = 'budi';
                demoPass.textContent = 'karyawan123';
                usernameInput.placeholder = 'Contoh: budi atau citra';
            }
        }

        // 3. Logika Transisi Slide-Up Bersamaan Seluruh Panel
        let currentPanelId = 'login';

        function switchPanel(targetPanelId) {
            if (currentPanelId === targetPanelId) return;

            // 1. Perbarui status Menu Navbar Link
            const navLinks = document.querySelectorAll('.nav-link-custom');
            navLinks.forEach(link => {
                link.classList.remove('active');
            });

            const activeLink = document.getElementById('nav-' + targetPanelId);
            if (activeLink) {
                activeLink.classList.add('active');
            }

            // 2. Dapatkan seluruh referensi panel split-viewport
            const currentPanel = document.getElementById('panel-' + currentPanelId);
            const targetPanel = document.getElementById('panel-' + targetPanelId);

            if (currentPanel && targetPanel) {
                // Berikan status keluar ke panel saat ini (meluncur naik ke atas -100%)
                currentPanel.classList.remove('panel-active');
                currentPanel.classList.add('panel-exit');

                // Hilangkan kelas keluar dari panel target dan jalankan meluncur dari bawah ke posisi layar awal (0%)
                targetPanel.classList.remove('panel-exit');
                targetPanel.classList.add('panel-active');

                // Bersihkan bekas kelas panel lama setelah durasi animasi transisi selesai (850ms)
                setTimeout(() => {
                    currentPanel.classList.remove('panel-exit');
                }, 850);

                // Perbarui penunjuk panel aktif saat ini
                currentPanelId = targetPanelId;
            }
        }
    </script>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>