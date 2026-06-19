<!-- Sidebar Component -->
<nav id="sidebar">
    <div class="sidebar-header d-flex align-items-center justify-content-between">
        <a href="#" class="brand">SIA<span>KAR</span></a>
    </div>

    <div class="px-4 py-3 d-flex align-items-center border-bottom border-secondary border-opacity-25">
        <img src="<?= BASEURL; ?>/uploads/<?= $_SESSION['foto']; ?>" class="profile-img-nav me-3" alt="Foto Profil">
        <div>
            <h6 class="mb-0 text-white text-truncate" style="max-width: 150px;"><?= $_SESSION['nama']; ?></h6>
            <small class="text-success fw-semibold" style="font-size: 0.75rem;"><i class="fa-solid fa-circle text-success me-1"></i><?= $_SESSION['role']; ?></small>
        </div>
    </div>

    <ul class="list-unstyled components">
        <?php if ($_SESSION['role'] === 'Admin') : ?>
            <!-- Menu Navigasi Khusus Admin -->
            <li class="<?= ($data['aktif_menu'] == 'dashboard') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/admin/dashboard"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            </li>
            <li class="<?= ($data['aktif_menu'] == 'karyawan') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/admin/karyawan"><i class="fa-solid fa-users"></i> Data Karyawan</a>
            </li>
            <li class="<?= ($data['aktif_menu'] == 'jabatan') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/admin/jabatan"><i class="fa-solid fa-briefcase"></i> Data Jabatan</a>
            </li>
            <li class="<?= ($data['aktif_menu'] == 'jam_kerja') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/admin/jam_kerja"><i class="fa-solid fa-clock"></i> Konfigurasi Jam</a>
            </li>
            <li class="<?= ($data['aktif_menu'] == 'pengajuan') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/admin/pengajuan"><i class="fa-solid fa-envelope-open-text"></i> Pengajuan Cuti</a>
            </li>
            <li class="<?= ($data['aktif_menu'] == 'laporan') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/admin/laporan"><i class="fa-solid fa-file-pdf"></i> Rekap Absensi</a>
            </li>
            <li class="<?= ($data['aktif_menu'] == 'riwayat_pulang_awal') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/admin/riwayat_pulang_awal"><i class="fa-solid fa-person-walking-arrow-loop-left"></i> Pengajuan Pulang Cepat</a>
            </li>
        <?php else : ?>
            <!-- Menu Navigasi Khusus Karyawan -->
            <li class="<?= ($data['aktif_menu'] == 'dashboard_karyawan') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/karyawan/dashboard"><i class="fa-solid fa-house-user"></i> Absensi Mandiri</a>
            </li>
            <li class="<?= ($data['aktif_menu'] == 'pengajuan_cuti') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/karyawan/pengajuan"><i class="fa-solid fa-paper-plane"></i> Ajukan Izin / Cuti</a>
            </li>
            <li class="<?= ($data['aktif_menu'] == 'riwayat_karyawan') ? 'active' : ''; ?>">
                <a href="<?= BASEURL; ?>/karyawan/riwayat"><i class="fa-solid fa-history"></i> Riwayat Kehadiran</a>
            </li>
        <?php endif; ?>
        
        <li class="logout-menu">
    <a href="<?= BASEURL; ?>/auth/logout" class="logout-btn">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Keluar</span>
    </a>
</li>
    </ul>
</nav>

<!-- Page Content Holder -->
<div id="content">
    <!-- Navbar Atas -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid p-0">
            <button type="button" id="sidebarCollapse" class="sidebar-toggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-muted d-none d-md-inline me-1">Selamat Datang, <strong><?= $_SESSION['nama']; ?></strong></span>
                <a href="<?= BASEURL; ?>/auth/logout" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-power-off me-1"></i> Keluar
                </a>
            </div>
        </div>
    </nav>
    <div class="container-fluid px-10 pt-1 pb-4"></div>