<?php
// ==============================================================================
// VIEW REKAP ABSENSI BULANAN (SIAKAR) - SMOOTH SCROLL INTEGRATION
// Representasi visual grid 1 s.d. 31 hari dengan fitur navigasi geser interaktif
// ==============================================================================

// Helper nama bulan Indonesia
$nama_bulan_indo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$bulan_aktif = $data['bulan_pilih'];
$tahun_aktif = $data['tahun_pilih'];
$karyawan_terpilih = $data['karyawan_pilih'];
$num_days = $data['num_days'];

// Inisialisasi Akumulasi Global untuk Rangkuman Statistik di Bawah Grid
$total_hadir_global = 0;
$total_izin_global = 0;
$total_sakit_global = 0;
$total_cuti_global = 0;
$total_alfa_global = 0;
$total_karyawan_aktif_tampil = count($data['rekap_data']);

foreach ($data['rekap_data'] as $k) {
    $total_hadir_global += $k['summary']['hadir'];
    $total_izin_global += $k['summary']['izin'];
    $total_sakit_global += $k['summary']['sakit'];
    $total_cuti_global += $k['summary']['cuti'];
    $total_alfa_global += $k['summary']['alfa'];
}

$total_seluruh_absensi = $total_hadir_global + $total_izin_global + $total_sakit_global + $total_cuti_global + $total_alfa_global;
$rata_persentase_kehadiran = 0;

if ($total_karyawan_aktif_tampil > 0) {
    $jumlah_persen = 0;
    foreach ($data['rekap_data'] as $k) {
        $jumlah_persen += $k['summary']['persentase'];
    }
    $rata_persentase_kehadiran = round($jumlah_persen / $total_karyawan_aktif_tampil, 2);
}

// Total Hari Kerja Individu Gabungan (Jumlah Karyawan Tampil * Hari Kerja Kantor)
$total_hari_kerja_gabungan = $total_karyawan_aktif_tampil * $data['total_hari_kerja_kantor'];
?>

<!-- Load Chart.js dari CDN resmi untuk visualisasi diagram donat distribusi -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* Cegah halaman melebar ke kanan */
    body, html {
        overflow-x: hidden;
        max-width: 100%;
    }
    .container, .container-fluid, .container-xxl, .container-xl {
        max-width: 100% !important;
        overflow-x: hidden;
    }

    /* Paksa konten utama tidak overflow */
    .main-content, .content-wrapper, .page-content,
    main, [class*="content"], [class*="main"] {
        overflow-x: hidden !important;
        max-width: 100% !important;
    }

    /* Icon lebih kecil di sel tabel */
    #scrollContainer .fa-solid,
    #scrollContainer .fa-regular {
        font-size: 0.78rem !important;
    }

    /* Form filter lebih kompak */
    .form-select, .form-control {
        font-size: 0.82rem !important;
        padding: 0.3rem 0.6rem !important;
    }
    .form-label {
        font-size: 0.72rem !important;
        margin-bottom: 0.2rem !important;
    }

    /* Styling Scrollbar Khusus untuk Panel Absensi Modern */
    .custom-scroll-container::-webkit-scrollbar {
        height: 8px;
    }
    .custom-scroll-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    .custom-scroll-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
        transition: background 0.2s;
    }
    .custom-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
    
    /* Efek Kursor Grab saat Fitur Seret Aktif */
    .grab-scroll {
        cursor: grab;
        user-select: none;
    }
    .grab-scroll:active {
        cursor: grabbing;
    }

    /* Pembatas Bayangan Indikator Overflow di Sisi Kiri & Kanan */
    .scroll-wrapper-relative {
        position: relative;
    }
    .scroll-shadow-indicator-left {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 30px;
        background: linear-gradient(to right, rgba(0,0,0,0.06), transparent);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.3s;
        z-index: 5;
    }
    .scroll-shadow-indicator-right {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 30px;
        background: linear-gradient(to left, rgba(0,0,0,0.06), transparent);
        pointer-events: none;
        opacity: 1;
        transition: opacity 0.3s;
        z-index: 5;
    }
</style>

<!-- Form Filter Pencarian Periode Bulanan & Penyaringan Karyawan Terpadu -->
<div class="card border-0 rounded-3 shadow-sm bg-white mb-3">
    <div class="card-body p-3">
        <form action="<?= BASEURL; ?>/admin/laporan" method="POST" class="row align-items-end g-2">
            <!-- 1. Dropdown Bulan -->
            <div class="col-12 col-md-3">
                <label for="bulan" class="form-label fw-bold small text-slate-700">BULAN REKAP</label>
                <select class="form-select" id="bulan" name="bulan">
                    <?php foreach ($nama_bulan_indo as $num => $nama) : ?>
                        <option value="<?= $num; ?>" <?= $num === $bulan_aktif ? 'selected' : ''; ?>><?= $nama; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- 2. Dropdown Tahun -->
            <div class="col-12 col-md-3">
                <label for="tahun" class="form-label fw-bold small text-slate-700">TAHUN</label>
                <select class="form-select" id="tahun" name="tahun">
                    <?php 
                    $current_year = intval(date('Y'));
                    for ($y = $current_year - 3; $y <= $current_year + 1; $y++) : 
                    ?>
                        <option value="<?= $y; ?>" <?= $y === $tahun_aktif ? 'selected' : ''; ?>><?= $y; ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <!-- 3. Dropdown Penyaring Karyawan -->
            <div class="col-12 col-md-4">
                <label for="karyawan_id" class="form-label fw-bold small text-slate-700">SARING PER KARYAWAN</label>
                <select class="form-select" id="karyawan_id" name="karyawan_id">
                    <option value="semua" <?= $karyawan_terpilih === null ? 'selected' : ''; ?>>-- Semua Karyawan --</option>
                    <?php foreach ($data['daftar_karyawan'] as $kar) : ?>
                        <option value="<?= $kar['id']; ?>" <?= (int)$karyawan_terpilih === (int)$kar['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($kar['nama']); ?> (NIK: <?= $kar['nik']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- 4. Tombol Submit -->
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary w-100 rounded-3 px-2 py-1 fw-semibold" style="font-size:0.82rem;">
                    <i class="fa-solid fa-filter me-1"></i> Saring Data
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==============================================================================
-- STRUKTUR UTAMA: DATA ABSENSI KARYAWAN SELAMA SEBULAN
-- ============================================================================== -->
<div class="card border-0 rounded-3 shadow-sm bg-white mb-4">
    <div class="card-body p-3">
        
        <!-- Header Laporan & Alat Bantu Navigasi Geser -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mb-3">
            <div class="text-center text-md-start">
                <h3 class="fw-bold text-slate-800 mb-1" style="font-size: 1.05rem;">DATA ABSENSI KARYAWAN SELAMA SEBULAN</h3>
                <p class="text-muted fw-semibold mb-0" style="font-size: 0.80rem;">
                    Periode: 1 – <?= $num_days; ?> <?= $nama_bulan_indo[$bulan_aktif]; ?> <?= $tahun_aktif; ?>
                    <?php if ($karyawan_terpilih !== null) : ?>
                        | <span class="text-primary">Terfilter: 1 Karyawan</span>
                    <?php endif; ?>
                </p>
            </div>
            
            <!-- Panel Alat Bantu Geser Cerdas + Tombol Cetak PDF -->
            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                <span class="text-muted small me-1 d-none d-sm-inline"><i class="fa-solid fa-arrows-left-right text-slate-400 me-1"></i> Geser Tabel:</span>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2 py-1" id="btnScrollLeft" style="font-size:0.75rem;">
                    <i class="fa-solid fa-angle-left"></i> Kiri
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2 py-1" id="btnScrollRight" style="font-size:0.75rem;">
                    Kanan <i class="fa-solid fa-angle-right"></i>
                </button>
                <!-- Tombol Cetak PDF -->
                <form action="<?= BASEURL; ?>/admin/cetak_pdf" method="POST" target="_blank" class="d-inline">
                    <input type="hidden" name="bulan" value="<?= $bulan_aktif; ?>">
                    <input type="hidden" name="tahun" value="<?= $tahun_aktif; ?>">
                    <input type="hidden" name="karyawan_id" value="<?= $karyawan_terpilih !== null ? $karyawan_terpilih : 'semua'; ?>">
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-1 fw-semibold" style="font-size:0.78rem;">
                        <i class="fa-solid fa-file-pdf me-1"></i> Cetak PDF
                    </button>
                </form>
            </div>
        </div>

        <!-- Wrapper dengan Indikator Bayangan Melayang -->
        <div class="scroll-wrapper-relative">
            <div class="scroll-shadow-indicator-left" id="shadowLeft"></div>
            <div class="scroll-shadow-indicator-right" id="shadowRight"></div>
            
            <!-- Container Scrollbox Utama -->
            <div class="table-responsive border border-slate-200 rounded-3 custom-scroll-container grab-scroll mb-3" id="scrollContainer">
                <table class="table table-bordered align-middle mb-0" style="min-width: 950px; font-size: 0.65rem;">
                    <thead class="table-dark text-center align-middle">
                        <tr>
                            <th rowspan="2" style="width: 30px; background-color: #0f172a;">No.</th>
                            <th rowspan="2" style="width: 120px; background-color: #0f172a; text-align: left;" class="px-2">Nama Karyawan</th>
                            <th rowspan="2" style="width: 90px; background-color: #0f172a; text-align: left;" class="px-2">Posisi</th>
                            <th colspan="<?= $num_days; ?>" style="background-color: #1e293b;" class="py-1.5">Tanggal (<?= $nama_bulan_indo[$bulan_aktif]; ?> <?= $tahun_aktif; ?>)</th>
                            <th rowspan="2" style="width: 36px; background-color: #0f172a;">Hadir</th>
                            <th rowspan="2" style="width: 32px; background-color: #0f172a;">Izin</th>
                            <th rowspan="2" style="width: 32px; background-color: #0f172a;">Sakit</th>
                            <th rowspan="2" style="width: 32px; background-color: #0f172a;">Cuti</th>
                            <th rowspan="2" style="width: 32px; background-color: #0f172a;">Alfa</th>
                            <th rowspan="2" style="width: 70px; background-color: #0f172a;">% Hadir</th>
                        </tr>
                        <tr style="background-color: #334155;">
                            <?php 
                            for ($d = 1; $d <= $num_days; $d++) : 
                                $date_str = "$tahun_aktif-$bulan_aktif-" . str_pad($d, 2, '0', STR_PAD_LEFT);
                                $day_name_en = date('D', strtotime($date_str));
                                $day_map = ['Mon'=>'Sen', 'Tue'=>'Sel', 'Wed'=>'Rab', 'Thu'=>'Kam', 'Fri'=>'Jum', 'Sat'=>'Sab', 'Sun'=>'Min'];
                                $day_indo = $day_map[$day_name_en] ?? 'Sen';
                                $is_weekend = ($day_indo === 'Sab' || $day_indo === 'Min');
                            ?>
                                <th class="py-0 px-0" style="width: 22px; font-size: 0.60rem; <?= $is_weekend ? 'background-color: #dc2626; color: #ffffff;' : 'background-color: #475569;'; ?>">
                                    <div class="fw-bold"><?= $d; ?></div>
                                    <div style="font-size: 0.52rem; opacity: 0.9;"><?= $day_indo; ?></div>
                                </th>
                            <?php endfor; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['rekap_data'])) : ?>
                            <tr>
                                <td colspan="<?= $num_days + 9; ?>" class="text-center py-5 text-muted fs-6">
                                    <i class="fa-regular fa-folder-open fa-2x d-block mb-2"></i>
                                    Tidak ada data karyawan aktif terdaftar yang cocok dengan filter.
                                </td>
                            </tr>
                        <?php else : $no = 1; foreach ($data['rekap_data'] as $k) : ?>
                            <tr>
                                <td class="text-center text-muted fw-semibold" style="font-size:0.65rem;"><?= $no++; ?></td>
                                <td class="fw-bold text-slate-800 px-1" style="font-size:0.65rem;"><?= htmlspecialchars($k['nama']); ?></td>
                                <td class="text-muted px-1" style="font-size:0.65rem;"><?= htmlspecialchars($k['posisi']); ?></td>
                                
                                <!-- Rendering Status Bulanan 1-31 Hari secara Berurutan -->
                                <?php 
                                for ($d = 1; $d <= $num_days; $d++) : 
                                    $status = $k['status_harian'][$d] ?? 'Belum';
                                    $cell_bg = '';
                                    $icon_render = '';

                                    if ($status === 'Libur') {
                                        $cell_bg = 'background-color: #f1f5f9;';
                                        $icon_render = '<i class="fa-solid fa-circle-minus text-slate-300 fs-6"></i>';
                                    } elseif ($status === 'Hadir') {
                                        $icon_render = '<i class="fa-solid fa-circle-check text-success fs-6" title="Hadir"></i>';
                                    } elseif ($status === 'Izin') {
                                        $icon_render = '<i class="fa-solid fa-circle-user text-warning fs-6" title="Izin"></i>';
                                    } elseif ($status === 'Sakit') {
                                        $icon_render = '<i class="fa-solid fa-circle-plus text-danger fs-6" style="transform: rotate(45deg);" title="Sakit"></i>';
                                    } elseif ($status === 'Cuti') {
                                        $icon_render = '<i class="fa-solid fa-calendar-days text-purple fs-6" style="color: #8b5cf6;" title="Cuti"></i>';
                                    } elseif ($status === 'Alfa') {
                                        $icon_render = '<i class="fa-solid fa-circle-xmark text-danger fs-6" title="Alfa"></i>';
                                    } else {
                                        $icon_render = '-';
                                    }
                                ?>
                                    <td class="text-center p-0" style="width: 22px; height: 28px; <?= $cell_bg; ?>">
                                        <div class="d-flex align-items-center justify-content-center h-100">
                                            <?= $icon_render; ?>
                                        </div>
                                    </td>
                                <?php endfor; ?>

                                <!-- Rekap Angka Total Absen Per Karyawan -->
                                <td class="text-center fw-bold text-slate-700 bg-light-soft" style="background-color: #fafafa;"><?= $k['summary']['hadir']; ?></td>
                                <td class="text-center fw-bold text-slate-700 bg-light-soft" style="background-color: #fafafa;"><?= $k['summary']['izin']; ?></td>
                                <td class="text-center fw-bold text-slate-700 bg-light-soft" style="background-color: #fafafa;"><?= $k['summary']['sakit']; ?></td>
                                <td class="text-center fw-bold text-slate-700 bg-light-soft" style="background-color: #fafafa;"><?= $k['summary']['cuti']; ?></td>
                                <td class="text-center fw-bold text-slate-700 bg-light-soft" style="background-color: #fafafa;"><?= $k['summary']['alfa']; ?></td>
                                
                                <!-- Persentase Individual Karyawan -->
                                <td class="text-center fw-bold text-success font-monospace" style="background-color: #fafafa; font-size: 0.65rem;">
                                    <?= $k['summary']['persentase']; ?>%
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Legenda / Keterangan Warna Icon Grid Kehadiran -->
        <div class="d-flex flex-wrap align-items-center justify-content-start gap-3 p-3 bg-light rounded-3 border border-slate-100" style="font-size: 0.82rem;">
            <span class="fw-bold text-slate-700">Keterangan:</span>
            <span class="d-flex align-items-center gap-1.5"><i class="fa-solid fa-circle-check text-success fs-6"></i> = Hadir</span>
            <span class="d-flex align-items-center gap-1.5"><i class="fa-solid fa-circle-user text-warning fs-6"></i> = Izin</span>
            <span class="d-flex align-items-center gap-1.5"><i class="fa-solid fa-circle-plus text-danger fs-6" style="transform: rotate(45deg);"></i> = Sakit</span>
            <span class="d-flex align-items-center gap-1.5"><i class="fa-solid fa-calendar-days text-purple fs-6" style="color: #8b5cf6;"></i> = Cuti</span>
            <span class="d-flex align-items-center gap-1.5"><i class="fa-solid fa-circle-minus text-slate-300 fs-6"></i> = Libur</span>
            <span class="d-flex align-items-center gap-1.5"><i class="fa-solid fa-circle-xmark text-danger fs-6"></i> Alfa: Tidak hadir tanpa keterangan</span>
            <span class="badge bg-secondary ms-auto text-xs px-2.5 py-1.5 rounded-pill" style="font-size: 0.72rem; color: #475569;">
                Persentase kehadiran dihitung dari total hari kerja (<?= $data['total_hari_kerja_kantor']; ?> hari) dalam sebulan.
            </span>
        </div>
    </div>
</div>

<!-- ==============================================================================
-- BLOK STATISTIK KPI, DIAGRAM DONUT, DAN PERSENTASE RATA-RATA DINAMIS
-- ============================================================================== -->
<div class="row g-4">
    <!-- 1. Card Rekapitulasi Keseluruhan / Terfilter (Kiri) -->
    <div class="col-12 col-xl-5 d-flex">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-4 w-full d-flex flex-column justify-content-between">
            <div>
                <h5 class="fw-bold text-slate-800 text-center text-uppercase tracking-wide mb-4" style="font-size: 0.95rem;">
                    REKAPITULASI <?= $karyawan_terpilih !== null ? 'KARYAWAN TERPILIH' : 'KESELURUHAN PEGAWAI'; ?>
                </h5>
                
                <!-- Item Stat Hadir -->
                <div class="d-flex justify-content-between align-items-center border-bottom border-slate-100 py-2.5">
                    <span class="d-flex align-items-center gap-2 fw-semibold text-slate-700">
                        <i class="fa-solid fa-circle-check text-success fs-5"></i> Total Hadir
                    </span>
                    <div class="text-end">
                        <span class="fw-bold fs-4 text-slate-800 d-block leading-none"><?= $total_hadir_global; ?></span>
                        <span class="text-xs text-muted font-monospace"><?= $total_seluruh_absensi > 0 ? round(($total_hadir_global / $total_seluruh_absensi) * 100, 2) : 0; ?>%</span>
                    </div>
                </div>

                <!-- Item Stat Izin -->
                <div class="d-flex justify-content-between align-items-center border-bottom border-slate-100 py-2.5">
                    <span class="d-flex align-items-center gap-2 fw-semibold text-slate-700">
                        <i class="fa-solid fa-circle-user text-warning fs-5"></i> Total Izin
                    </span>
                    <div class="text-end">
                        <span class="fw-bold fs-4 text-slate-800 d-block leading-none"><?= $total_izin_global; ?></span>
                        <span class="text-xs text-muted font-monospace"><?= $total_seluruh_absensi > 0 ? round(($total_izin_global / $total_seluruh_absensi) * 100, 2) : 0; ?>%</span>
                    </div>
                </div>

                <!-- Item Stat Sakit -->
                <div class="d-flex justify-content-between align-items-center border-bottom border-slate-100 py-2.5">
                    <span class="d-flex align-items-center gap-2 fw-semibold text-slate-700">
                        <i class="fa-solid fa-circle-plus text-danger fs-5" style="transform: rotate(45deg);"></i> Total Sakit
                    </span>
                    <div class="text-end">
                        <span class="fw-bold fs-4 text-slate-800 d-block leading-none"><?= $total_sakit_global; ?></span>
                        <span class="text-xs text-muted font-monospace"><?= $total_seluruh_absensi > 0 ? round(($total_sakit_global / $total_seluruh_absensi) * 100, 2) : 0; ?>%</span>
                    </div>
                </div>

                <!-- Item Stat Cuti -->
                <div class="d-flex justify-content-between align-items-center border-bottom border-slate-100 py-2.5">
                    <span class="d-flex align-items-center gap-2 fw-semibold text-slate-700">
                        <i class="fa-solid fa-calendar-days text-purple fs-5" style="color: #8b5cf6;"></i> Total Cuti
                    </span>
                    <div class="text-end">
                        <span class="fw-bold fs-4 text-slate-800 d-block leading-none"><?= $total_cuti_global; ?></span>
                        <span class="text-xs text-muted font-monospace"><?= $total_seluruh_absensi > 0 ? round(($total_cuti_global / $total_seluruh_absensi) * 100, 2) : 0; ?>%</span>
                    </div>
                </div>

                <!-- Item Stat Alfa -->
                <div class="d-flex justify-content-between align-items-center py-2.5">
                    <span class="d-flex align-items-center gap-2 fw-semibold text-slate-700">
                        <i class="fa-solid fa-circle-xmark text-danger fs-5"></i> Total Alfa
                    </span>
                    <div class="text-end">
                        <span class="fw-bold fs-4 text-slate-800 d-block leading-none"><?= $total_alfa_global; ?></span>
                        <span class="text-xs text-muted font-monospace"><?= $total_seluruh_absensi > 0 ? round(($total_alfa_global / $total_seluruh_absensi) * 100, 2) : 0; ?>%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Card Chart Donut Kehadiran (Tengah) -->
    <div class="col-12 col-md-6 col-xl-4 d-flex">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-4 w-full text-center d-flex flex-column justify-content-between">
            <h5 class="fw-bold text-slate-800 text-uppercase tracking-wide mb-3" style="font-size: 0.95rem;">
                DISTRIBUSI KEHADIRAN
            </h5>
            <div class="d-flex justify-content-center align-items-center flex-grow-1" style="max-height: 200px; position: relative;">
                <canvas id="chartKehadiran" style="max-width: 190px; max-height: 190px;"></canvas>
            </div>
            <div class="d-flex justify-content-center gap-3 flex-wrap mt-3" style="font-size: 0.72rem;">
                <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 8px; height: 8px; background-color: #10b981;"></span> Hadir</span>
                <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 8px; height: 8px; background-color: #f59e0b;"></span> Izin</span>
                <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 8px; height: 8px; background-color: #ef4444;"></span> Sakit</span>
                <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 8px; height: 8px; background-color: #8b5cf6;"></span> Cuti</span>
                <span class="d-flex align-items-center gap-1"><span class="d-inline-block rounded-circle" style="width: 8px; height: 8px; background-color: #dc2626;"></span> Alfa</span>
            </div>
        </div>
    </div>

    <!-- 3. Card Angka Rata-rata Kehadiran Bulanan (Kanan) -->
    <div class="col-12 col-md-6 col-xl-3 d-flex">
        <div class="card border-0 rounded-3 shadow-sm p-4 w-full text-center d-flex flex-column justify-content-between" style="background-color: #f8fafc; border: 1px solid #e2e8f0 !important;">
            <h5 class="fw-bold text-uppercase tracking-wide" style="font-size: 0.95rem; color: #1e293b;">
                RATA-RATA KEHADIRAN
            </h5>
            <div class="my-auto">
                <span class="fw-bold font-monospace d-block leading-none" style="font-size: 3.8rem; color: #1e40af;">
                    <?= $rata_persentase_kehadiran; ?>%
                </span>
                <span class="fw-semibold d-block mt-2" style="font-size: 0.82rem; color: #334155;">
                    (<?= $total_hadir_global; ?> dari <?= $total_hari_kerja_gabungan; ?> hari kerja)
                </span>
            </div>
            <div class="rounded-3 p-2 text-center" style="border: 1px dashed #94a3b8; background-color: #e2e8f0;">
                <span class="d-block" style="font-size: 0.75rem; color: #334155;">Total Hari Kerja: <strong style="color: #0f172a;"><?= $total_hari_kerja_gabungan; ?> hari</strong></span>
                <span class="d-block" style="font-size: 0.72rem; color: #475569;">(<?= $total_karyawan_aktif_tampil; ?> karyawan x <?= $data['total_hari_kerja_kantor']; ?> hari kerja)</span>
            </div>
        </div>
    </div>
</div>

<script>
    // Inisialisasi Chart Distribusi Kehadiran Diagram Donut menggunakan Chart.js
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('chartKehadiran').getContext('2d');
        
        const dataHadir = <?= $total_hadir_global; ?>;
        const dataIzin = <?= $total_izin_global; ?>;
        const dataSakit = <?= $total_sakit_global; ?>;
        const dataCuti = <?= $total_cuti_global; ?>;
        const dataAlfa = <?= $total_alfa_global; ?>;

        const totalAbsen = dataHadir + dataIzin + dataSakit + dataCuti + dataAlfa;

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Izin', 'Sakit', 'Cuti', 'Alfa'],
                datasets: [{
                    data: [dataHadir, dataIzin, dataSakit, dataCuti, dataAlfa],
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#dc2626'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const val = context.raw;
                                const percent = totalAbsen > 0 ? ((val / totalAbsen) * 100).toFixed(2) : 0;
                                return ` ${context.label}: ${val} (${percent}%)`;
                            }
                        }
                    }
                }
            }
        });

        // ==============================================================================
        // SISTEM KENDALI GESER INTERAKTIF (GRAB-TO-SCROLL & SMOOTH BUTTON NAVIGATION)
        // ==============================================================================
        const slider = document.getElementById('scrollContainer');
        const btnLeft = document.getElementById('btnScrollLeft');
        const btnRight = document.getElementById('btnScrollRight');
        const shadowLeft = document.getElementById('shadowLeft');
        const shadowRight = document.getElementById('shadowRight');

        let isDown = false;
        let startX;
        let scrollLeft;

        // 1. Logika Klik-Seret (Drag-and-Scroll) menggunakan Mouse
        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
        });

        slider.addEventListener('mouseleave', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mouseup', () => {
            isDown = false;
            slider.classList.remove('active');
        });

        slider.addEventListener('mousemove', (e) => {
            if(!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 1.5; // Atur pengali kecepatan geser sesuai selera
            slider.scrollLeft = scrollLeft - walk;
        });

        // 2. Logika Geser Halus menggunakan Tombol Navigasi Kiri & Kanan
        const scrollDistance = 200; // Jarak geser dalam satuan piksel sekali klik
        
        btnLeft.addEventListener('click', () => {
            slider.scrollBy({
                left: -scrollDistance,
                behavior: 'smooth'
            });
        });

        btnRight.addEventListener('click', () => {
            slider.scrollBy({
                left: scrollDistance,
                behavior: 'smooth'
            });
        });

        // 3. Logika Menampilkan / Menyembunyikan Efek Bayangan Overflow Melayang
        function updateShadowIndicators() {
            const maxScrollLeft = slider.scrollWidth - slider.clientWidth;
            
            // Indikator Bayangan Sisi Kiri
            if (slider.scrollLeft > 5) {
                shadowLeft.style.opacity = '1';
            } else {
                shadowLeft.style.opacity = '0';
            }

            // Indikator Bayangan Sisi Kanan
            if (slider.scrollLeft < maxScrollLeft - 5) {
                shadowRight.style.opacity = '1';
            } else {
                shadowRight.style.opacity = '0';
            }
        }

        // Jalankan pemeriksaan status bayangan saat digeser maupun saat layar diubah ukurannya
        slider.addEventListener('scroll', updateShadowIndicators);
        window.addEventListener('resize', updateShadowIndicators);

        // Inisialisasi awal indikator bayangan setelah DOM selesai dimuat
        setTimeout(updateShadowIndicators, 300);
    });
</script>