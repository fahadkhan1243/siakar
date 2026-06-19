<!-- ==============================================================================
-- VIEW DASHBOARD ADMIN (ORIGINAL STRUCTURE WITH EMBEDDED SCROLL)
-- Menampilkan ringkasan metrik, grafik garis dinamis, dan log dengan scroll internal.
-- ============================================================================== -->

<div class="row mb-3">
    <div class="col-12">
        <h4 class="fw-bold mb-1 text-slate-800">Ringkasan Dashboard</h4>
        <p class="text-muted small">Statistik terkini pengelolaan absensi karyawan harian.</p>
    </div>
</div>

<!-- Grid Metrik Statistik Karyawan -->
<div class="row g-3 mb-3">
    <!-- 1. Total Karyawan Aktif -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.72rem; letter-spacing: 0.5px;">Karyawan Aktif</h6>
                    <h4 class="fw-bold mb-0 text-slate-900"><?= $data['total_karyawan']; ?></h3>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                    <i class="fa-solid fa-users fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Persentase Kehadiran Hari Ini -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.72rem; letter-spacing: 0.5px;">Hadir Hari Ini</h6>
                    <h4 class="fw-bold mb-0 text-success"><?= $data['persentase_kehadiran']; ?>%</h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                    <i class="fa-solid fa-user-check fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Persetujuan Pending -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.72rem; letter-spacing: 0.5px;">Persetujuan Pending</h6>
                    <h4 class="fw-bold mb-0 text-warning"><?= $data['pending_persetujuan']; ?></h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                    <i class="fa-solid fa-clock-rotate-left fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Total Administrator -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="card card-stat h-100 bg-white">
            <div class="card-body d-flex align-items-center justify-content-between p-3">
                <div>
                    <h6 class="text-muted text-uppercase small fw-bold mb-2" style="font-size: 0.72rem; letter-spacing: 0.5px;">Administrator</h6>
                    <h4 class="fw-bold mb-0 text-dark"><?= $data['total_admin']; ?></h3>
                </div>
                <div class="bg-dark bg-opacity-10 text-dark rounded-3 p-3">
                    <i class="fa-solid fa-user-shield fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris Visualisasi Grafik dan Aktivitas Log -->
<div class="row g-4">
    <!-- Chart Kehadiran Garis (Kiri) -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 rounded-3 shadow-sm h-100 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0 text-slate-800" style="font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px;">Grafik Kehadiran Mingguan</h5>
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill small">7 Hari Terakhir</span>
            </div>
            <div class="card-body px-4 pb-4">
                <div style="position: relative; height:220px; width:100%">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- REVISI: Timeline Aktivitas Log dengan Scroll Area Mandiri (Kanan) -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 rounded-3 shadow-sm h-100 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-slate-800" style="font-size: 0.95rem; text-transform: uppercase; letter-spacing: 0.5px;">Aktivitas Log Terbaru</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <!-- Kontainer Scroll Mandiri dengan Batasan Tinggi Setara Grafik (320px) -->
                <div class="timeline-scroll-container custom-scrollbar" style="height: 220px; overflow-y: auto; padding-right: 8px;">
                    <?php if (empty($data['logs'])) : ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">Belum ada log aktivitas</p>
                        </div>
                    <?php else : ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($data['logs'] as $log) : ?>
                                <li class="list-group-item px-0 py-3 border-0 border-bottom">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <span class="badge bg-secondary bg-opacity-10 text-dark font-monospace" style="font-size: 0.72rem; padding: 4px 8px;">
                                            <?= htmlspecialchars($log['nama'] ?? $log['username']); ?>
                                        </span>
                                        <small class="text-muted text-xs font-monospace" style="font-size: 0.75rem;">
                                            <?= date('H:i', strtotime($log['created_at'])); ?> WIB
                                        </small>
                                    </div>
                                    <p class="mb-0 text-slate-700" style="font-size: 0.82rem; line-height: 1.45;">
                                        <?= htmlspecialchars($log['aktivitas']); ?>
                                    </p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>