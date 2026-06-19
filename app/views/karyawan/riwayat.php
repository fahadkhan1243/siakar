<!-- ==============================================================================
-- VIEW RIWAYAT KEHADIRAN KARYAWAN (SIAKAR)
-- Menampilkan akumulasi log kehadiran personal, visualisasi foto, & lokasi peta
-- ============================================================================== -->

<?php
$nama_bulan_indo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$bulan_aktif = $data['bulan_pilih'];
$tahun_aktif = $data['tahun_pilih'];

// Kalkulasi statistik riwayat bulanan di sisi Karyawan
$hadir = 0;
$terlambat = 0;
$izin = 0;
$sakit = 0;
$cuti = 0;
$alfa = 0;

foreach ($data['riwayat'] as $r) {
    if ($r['status'] === 'Hadir') $hadir++;
    elseif ($r['status'] === 'Terlambat') $terlambat++;
    elseif ($r['status'] === 'Izin') $izin++;
    elseif ($r['status'] === 'Sakit') $sakit++;
    elseif ($r['status'] === 'Cuti') $cuti++;
    elseif ($r['status'] === 'Alfa') $alfa++;
}

$total_hari_aktif = $hadir + $terlambat + $izin + $sakit + $cuti + $alfa;
?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1 text-slate-800">Riwayat Kehadiran</h4>
        <p class="text-muted small">Tinjau rekapitulasi data absensi, foto bukti, dan log waktu kehadiran bulanan Anda.</p>
    </div>
</div>

<!-- ==============================================================================
-- FORM FILTER BULANAN (SIAKAR)
-- ============================================================================== -->
<div class="card border-0 rounded-3 shadow-sm bg-white mb-4">
    <div class="card-body p-3">
        <form action="<?= BASEURL; ?>/karyawan/riwayat" method="POST" class="row align-items-end g-2">
            <div class="col-12 col-md-5">
                <label for="bulan" class="form-label fw-bold text-slate-700" style="font-size: 0.78rem; margin-bottom: 4px;">PILIH BULAN</label>
                <select class="form-select form-select-sm" id="bulan" name="bulan">
                    <?php foreach ($nama_bulan_indo as $num => $nama) : ?>
                        <option value="<?= $num; ?>" <?= $num === $bulan_aktif ? 'selected' : ''; ?>><?= $nama; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-5">
                <label for="tahun" class="form-label fw-bold text-slate-700" style="font-size: 0.78rem; margin-bottom: 4px;">TAHUN</label>
                <select class="form-select form-select-sm" id="tahun" name="tahun">
                    <?php 
                    $current_year = intval(date('Y'));
                    for ($y = $current_year - 3; $y <= $current_year + 1; $y++) : 
                    ?>
                        <option value="<?= $y; ?>" <?= $y === $tahun_aktif ? 'selected' : ''; ?>><?= $y; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-full rounded-3 py-1.5 fw-semibold">
                    <i class="fa-solid fa-filter me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ==============================================================================
-- KARTU KPI RINGKASAN STATUS BULANAN
-- ============================================================================== -->
<div class="row g-3 mb-4">
    <!-- Hadir & Tepat Waktu -->
    <div class="col-6 col-md-2">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3 text-center">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.68rem;">Hadir</span>
            <h4 class="fw-bold text-success mb-0"><?= $hadir; ?> <small class="fs-6 fw-normal text-muted">Hari</small></h4>
        </div>
    </div>
    
    <!-- Terlambat -->
    <div class="col-6 col-md-2">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3 text-center">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.68rem;">Terlambat</span>
            <h4 class="fw-bold text-warning mb-0"><?= $terlambat; ?> <small class="fs-6 fw-normal text-muted">Hari</small></h4>
        </div>
    </div>

    <!-- Izin -->
    <div class="col-6 col-md-2">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3 text-center">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.68rem;">Izin</span>
            <h4 class="fw-bold text-info mb-0"><?= $izin; ?> <small class="fs-6 fw-normal text-muted">Hari</small></h4>
        </div>
    </div>

    <!-- Sakit -->
    <div class="col-6 col-md-2">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3 text-center">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.68rem;">Sakit</span>
            <h4 class="fw-bold text-danger mb-0"><?= $sakit; ?> <small class="fs-6 fw-normal text-muted">Hari</small></h4>
        </div>
    </div>

    <!-- Cuti -->
    <div class="col-6 col-md-2">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3 text-center">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.68rem;">Cuti</span>
            <h4 class="fw-bold text-purple mb-0" style="color: #8b5cf6;"><?= $cuti; ?> <small class="fs-6 fw-normal text-muted">Hari</small></h4>
        </div>
    </div>

    <!-- Tanpa Keterangan / Alfa -->
    <div class="col-6 col-md-2">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3 text-center">
            <span class="text-muted small fw-semibold text-uppercase d-block mb-1" style="font-size: 0.68rem;">Alfa</span>
            <h4 class="fw-bold text-danger mb-0"><?= $alfa; ?> <small class="fs-6 fw-normal text-muted">Hari</small></h4>
        </div>
    </div>
</div>

<!-- ==============================================================================
-- TABEL RINCI LOG KEHADIRAN BULANAN
-- ============================================================================== -->
<div class="card border-0 rounded-3 shadow-sm bg-white p-4 mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th>Hari & Tanggal</th>
                    <th class="text-center">Jam Masuk</th>
                    <th class="text-center">Jam Pulang</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 100px;"></th>
                    <th class="text-center" style="width: 120px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['riwayat'])) : ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-regular fa-folder-open fa-3x d-block text-slate-300 mb-2"></i>
                            Belum ada riwayat pencatatan absensi pada periode <?= $nama_bulan_indo[$bulan_aktif]; ?> <?= $tahun_aktif; ?>.
                        </td>
                    </tr>
                <?php else : $no = 1; foreach ($data['riwayat'] as $r) : 
                    // Konversi hari indo
                    $day_en = date('D', strtotime($r['tanggal']));
                    $day_map = ['Mon'=>'Senin', 'Tue'=>'Selasa', 'Wed'=>'Rabu', 'Thu'=>'Kamis', 'Fri'=>'Jumat', 'Sat'=>'Sabtu', 'Sun'=>'Minggu'];
                    $hari_indo = $day_map[$day_en] ?? 'Senin';
                ?>
                    <tr>
                        <!-- Nomor Urut -->
                        <td class="text-center text-muted fw-semibold"><?= $no++; ?></td>
                        
                        <!-- Hari & Tanggal -->
                        <td>
                            <div class="fw-bold text-slate-800"><?= $hari_indo; ?>,</div>
                            <div class="text-muted text-xs"><?= date('d M Y', strtotime($r['tanggal'])); ?></div>
                        </td>

                        <!-- Jam Masuk -->
                        <td class="text-center font-monospace fw-bold text-slate-700">
                            <?= !empty($r['jam_masuk']) ? date('H:i:s', strtotime($r['jam_masuk'])) : '--:--:--'; ?>
                        </td>

                        <!-- Jam Pulang -->
                        <td class="text-center font-monospace fw-bold text-slate-700">
                            <?= !empty($r['jam_pulang']) ? date('H:i:s', strtotime($r['jam_pulang'])) : '--:--:--'; ?>
                        </td>

                        <!-- Status Badge -->
                        <td class="text-center">
                            <?php if ($r['status'] === 'Hadir') : ?>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-1.5 rounded-pill fw-semibold">
                                    <i class="fa-solid fa-circle-check me-1"></i> Hadir
                                </span>
                            <?php elseif ($r['status'] === 'Terlambat') : ?>
                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-1.5 rounded-pill fw-semibold">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i> Terlambat
                                </span>
                            <?php elseif ($r['status'] === 'Izin') : ?>
                                <span class="badge bg-info bg-opacity-10 text-info px-3 py-1.5 rounded-pill fw-semibold">
                                    <i class="fa-solid fa-circle-user me-1"></i> Izin
                                </span>
                            <?php elseif ($r['status'] === 'Sakit') : ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1.5 rounded-pill fw-semibold">
                                    <i class="fa-solid fa-circle-plus me-1" style="transform: rotate(45deg);"></i> Sakit
                                </span>
                            <?php elseif ($r['status'] === 'Cuti') : ?>
                                <span class="badge bg-purple bg-opacity-10 text-purple px-3 py-1.5 rounded-pill fw-semibold" style="color: #8b5cf6;">
                                    <i class="fa-solid fa-calendar-days me-1"></i> Cuti
                                </span>
                            <?php else : ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1.5 rounded-pill fw-semibold">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Alfa
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Swafoto Selfie (Jika Ada) -->
                        <td class="text-center">
                            <?php if (!empty($r['foto'])) : ?>
                                <button type="button" class="btn p-0" onclick="lihatSelfie('<?= $r['foto']; ?>', '<?= date('d M Y', strtotime($r['tanggal'])); ?>')">
                                    <img src="<?= BASEURL; ?>/uploads/absensi/<?= $r['foto']; ?>" 
                                         class="rounded shadow-xs border border-slate-200" 
                                         style="width: 32px; height: 32px; object-fit: cover;"
                                         onerror="this.src='<?= BASEURL; ?>/uploads/default.png'">
                                </button>
                            <?php else : ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>

                        <!-- Lokasi GPS Map -->
                        <td class="text-center">
                            <?php if (!empty($r['latitude']) && !empty($r['longitude'])) : ?>
                                <a href="https://www.google.com/maps?q=<?= $r['latitude']; ?>,<?= $r['longitude']; ?>" 
                                   target="_blank" 
                                   class="btn btn-xs btn-outline-dark rounded-pill px-2.5 py-1">
                                    <i class="fa-solid fa-location-dot text-danger me-1"></i> Lihat Peta
                                </a>
                            <?php else : ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ==============================================================================
-- MODAL PREVIEW SWAFOTO ABSENSI
-- ============================================================================== -->
<div class="modal fade" id="modalPreviewSelfie" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-camera me-2"></i>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <span class="text-muted small d-block mb-2">Tanggal Absen: <strong id="selfieTanggal"></strong></span>
                <img id="selfieImage" src="" class="img-fluid rounded border border-slate-200 shadow-sm" style="max-height: 400px; width: 100%; object-fit: cover;" alt="Selfie Absensi">
            </div>
        </div>
    </div>
</div>

<script>
    // Membuka modal pop-up preview swafoto
    function lihatSelfie(fileName, tglStr) {
        document.getElementById('selfieTanggal').textContent = tglStr;
        document.getElementById('selfieImage').src = '<?= BASEURL; ?>/uploads/absensi/' + fileName;

        const modal = new bootstrap.Modal(document.getElementById('modalPreviewSelfie'));
        modal.show();
    }
</script>