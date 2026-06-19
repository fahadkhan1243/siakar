<!-- ==============================================================================
-- VIEW DASHBOARD KARYAWAN — FITUR PULANG AWAL EDITION
-- Tambahan: Modal alasan pulang awal (Izin/Sakit/Dinas Luar/Keperluan Mendadak)
--           + upload bukti opsional + indikator toleransi jam pulang.
-- ============================================================================== -->

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1 text-slate-800">Absensi Mandiri</h4>
        <p class="text-muted small">Silakan lakukan pencatatan kehadiran harian Anda sesuai jadwal kerja.</p>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Kartu Jam Server Real-time -->
    <div class="col-12 col-md-5 col-lg-4">
        <div class="card border-0 rounded-3 shadow-sm text-center h-100 bg-white">
            <div class="card-header bg-dark text-white py-3 rounded-top-3">
                <h6 class="mb-0 fw-semibold text-uppercase tracking-wider">Waktu Server Real-Time</h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-center py-5">
                <p class="text-muted small mb-1" id="real-date">Loading Tanggal...</p>
                <h1 class="display-4 fw-bold text-slate-900 mb-2" id="real-clock">00:00:00</h1>
                <span class="badge bg-success bg-opacity-10 text-success align-self-center px-3 py-2 rounded-pill small">
                    <i class="fa-solid fa-clock me-1"></i> Zona Waktu Asia/Jakarta (WIB)
                </span>
            </div>
        </div>
    </div>

    <!-- Kartu Aksi Pencatatan Absensi -->
    <div class="col-12 col-md-7 col-lg-8">
        <div class="card border-0 rounded-3 shadow-sm h-100 bg-white">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h5 class="fw-bold mb-0 text-slate-800">Status Kehadiran Hari Ini</h5>
            </div>
            <div class="card-body px-4 pb-4">
                <!-- Info Jadwal Jam Kerja -->
                <div class="row text-center mb-4">
                    <div class="col-4 border-end">
                        <small class="text-muted text-uppercase fw-semibold d-block mb-1" style="font-size: 0.75rem;">Jadwal Masuk</small>
                        <h5 class="fw-bold text-slate-800 mb-1"><?= substr($data['jam_config']['jam_masuk'], 0, 5); ?> WIB</h5>
                        <small class="text-muted">Toleransi: <?= $data['jam_config']['toleransi_keterlambatan']; ?> mnt</small>
                    </div>
                    <div class="col-4 border-end">
                        <small class="text-muted text-uppercase fw-semibold d-block mb-1" style="font-size: 0.75rem;">Jadwal Pulang</small>
                        <h5 class="fw-bold text-slate-800 mb-1"><?= substr($data['jam_config']['jam_pulang'], 0, 5); ?> WIB</h5>
                        <small class="text-muted">Toleransi: <?= $data['toleransi_pulang']; ?> mnt</small>
                    </div>
                    <div class="col-4">
                        <small class="text-muted text-uppercase fw-semibold d-block mb-1" style="font-size: 0.75rem;">Boleh Pulang Dari</small>
                        <h5 class="fw-bold text-warning mb-1"><?= substr($data['batas_pulang_awal'], 0, 5); ?> WIB</h5>
                        <small class="text-muted">Tanpa alasan</small>
                    </div>
                </div>

                <!-- Status & Tombol Absen -->
                <div class="p-3 border rounded-3 bg-light bg-opacity-50 text-center">
                    <?php if (!$data['absen_hari_ini']) : ?>
                        <p class="text-slate-600 mb-3 small">
                            <i class="fa-solid fa-circle-info text-warning me-1"></i>
                            Anda belum mencatatkan absensi masuk hari ini.
                        </p>
                        <form id="form-absen-masuk" action="<?= BASEURL; ?>/karyawan/absen_masuk" method="POST">
                            <button type="button" onclick="confirmAbsen('masuk')"
                                    class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-semibold shadow-sm">
                                <i class="fa-solid fa-sign-in-alt me-2"></i> Absen Masuk Sekarang
                            </button>
                        </form>

                    <?php elseif (in_array($data['absen_hari_ini']['status'], ['Izin','Sakit','Cuti'])) : ?>
                        <div class="py-2">
                            <i class="fa-solid fa-calendar-day fa-3x text-info mb-3"></i>
                            <h5 class="fw-bold text-info mb-1">Status: <?= $data['absen_hari_ini']['status']; ?></h5>
                            <p class="text-muted small mb-0">
                                Hari ini Anda dibebaskan dari kewajiban presensi karena dispensasi resmi.
                            </p>
                        </div>

                    <?php elseif ($data['absen_hari_ini']['jam_masuk'] && !$data['absen_hari_ini']['jam_keluar']) : ?>
                        <div class="row align-items-center justify-content-center mb-3">
                            <div class="col-auto">
                                <span class="badge bg-success px-3 py-2 rounded-pill small">
                                    <i class="fa-solid fa-check-circle me-1"></i>
                                    Masuk: <?= date('H:i', strtotime($data['absen_hari_ini']['jam_masuk'])); ?> WIB
                                </span>
                            </div>
                            <div class="col-auto">
                                <span class="badge <?= ($data['absen_hari_ini']['status'] == 'Terlambat') ? 'bg-warning text-dark' : 'bg-primary'; ?> px-3 py-2 rounded-pill small">
                                    Status: <?= $data['absen_hari_ini']['status']; ?>
                                </span>
                            </div>
                        </div>
                        <p class="text-slate-600 mb-3 small">
                            <i class="fa-solid fa-circle-info text-primary me-1"></i>
                            Absen masuk berhasil. Jangan lupa absen pulang saat waktu kerja berakhir.
                        </p>
                        <!-- Tombol Absen Pulang — trigger cek JS dulu -->
                        <button type="button"
                                onclick="handleAbsenPulang('<?= substr($data['batas_pulang_awal'],0,5); ?>')"
                                class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-semibold shadow-sm">
                            <i class="fa-solid fa-sign-out-alt me-2"></i> Absen Pulang Sekarang
                        </button>

                    <?php else : ?>
                        <div class="py-3">
                            <i class="fa-solid fa-circle-check fa-3x text-success mb-3"></i>
                            <h5 class="fw-bold text-success mb-1">Presensi Hari Ini Selesai</h5>
                            <p class="text-muted small mb-0">
                                Jam Masuk: <?= date('H:i', strtotime($data['absen_hari_ini']['jam_masuk'])); ?> WIB
                                | Jam Keluar: <?= date('H:i', strtotime($data['absen_hari_ini']['jam_keluar'])); ?> WIB
                                <?php if (!empty($data['absen_hari_ini']['pulang_awal']) && $data['absen_hari_ini']['pulang_awal'] == 1) : ?>
                                    <br><span class="badge bg-warning text-dark mt-1">
                                        <i class="fa-solid fa-clock-rotate-left me-1"></i>
                                        Pulang Awal — <?= htmlspecialchars($data['absen_hari_ini']['pulang_awal_alasan']); ?>
                                    </span>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Riwayat Kehadiran -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 rounded-3 shadow-sm bg-white">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-slate-800">10 Riwayat Presensi Terakhir</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width:50px;">No</th>
                                <th>Tanggal</th>
                                <th class="text-center">Jam Masuk</th>
                                <th class="text-center">Jam Keluar</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Keterangan Pulang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['riwayat'])) : ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Belum ada riwayat absensi tercatat.
                                    </td>
                                </tr>
                            <?php else : $no = 1; foreach ($data['riwayat'] as $r) : ?>
                                <tr>
                                    <td class="text-center text-muted"><?= $no++; ?></td>
                                    <td class="fw-medium text-slate-700">
                                        <?= date('d F Y', strtotime($r['tanggal'])); ?>
                                    </td>
                                    <td class="text-center text-success font-monospace fw-semibold">
                                        <?= $r['jam_masuk']  ? date('H:i', strtotime($r['jam_masuk']))  . ' WIB' : '-'; ?>
                                    </td>
                                    <td class="text-center text-primary font-monospace fw-semibold">
                                        <?= $r['jam_keluar'] ? date('H:i', strtotime($r['jam_keluar'])) . ' WIB' : '-'; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        $badge_class = 'bg-secondary';
                                        switch ($r['status']) {
                                            case 'Hadir':    $badge_class = 'bg-success';             break;
                                            case 'Terlambat':$badge_class = 'bg-warning text-dark';    break;
                                            case 'Izin': case 'Sakit': case 'Cuti':
                                                             $badge_class = 'bg-info text-dark';        break;
                                            case 'Alfa':     $badge_class = 'bg-danger';               break;
                                        }
                                        ?>
                                        <span class="badge <?= $badge_class; ?> rounded-pill px-3 py-2 text-xs fw-semibold">
                                            <?= $r['status']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($r['pulang_awal']) && $r['pulang_awal'] == 1) : ?>
                                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1" style="font-size:0.72rem;">
                                                <i class="fa-solid fa-arrow-left me-1"></i>
                                                <?= htmlspecialchars($r['pulang_awal_alasan']); ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ==============================================================================
     MODAL: FORM ALASAN PULANG LEBIH AWAL
     Muncul otomatis jika jam sekarang < batas_pulang_awal
     Menggunakan multipart/form-data untuk mendukung upload bukti
     ============================================================================== -->
<div class="modal fade" id="modalPulangAwal" tabindex="-1" aria-labelledby="modalPulangAwalLabel" aria-hidden="true"
     data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg">

            <!-- Header -->
            <div class="modal-header py-3" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff;">
                <h5 class="modal-title fw-bold" id="modalPulangAwalLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Konfirmasi Pulang Lebih Awal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <form id="form-absen-pulang-awal"
                  action="<?= BASEURL; ?>/karyawan/absen_pulang"
                  method="POST"
                  enctype="multipart/form-data">

                <div class="modal-body p-4">

                    <!-- Info waktu -->
                    <div class="alert alert-warning border-0 rounded-3 mb-4 py-2 px-3" style="font-size:0.85rem;">
                        <i class="fa-solid fa-clock me-1"></i>
                        Anda akan pulang sebelum jadwal
                        <strong><?= substr($data['jam_config']['jam_pulang'], 0, 5); ?> WIB</strong>.
                        Harap isi alasan dengan benar.
                    </div>

                    <!-- 1. Pilih Alasan (wajib) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-slate-700 text-uppercase">
                            Alasan Pulang Awal <span class="text-danger">*</span>
                        </label>
                        <div class="row g-2">
                            <?php
                            $alasan_opts = [
                                ['value' => 'Izin',              'icon' => 'fa-file-lines',     'color' => 'primary'],
                                ['value' => 'Sakit',             'icon' => 'fa-kit-medical',    'color' => 'danger'],
                                ['value' => 'Dinas Luar',        'icon' => 'fa-briefcase',      'color' => 'info'],
                                ['value' => 'Keperluan Mendadak','icon' => 'fa-bolt',           'color' => 'warning'],
                            ];
                            foreach ($alasan_opts as $opt) :
                            ?>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="pulang_awal_alasan"
                                       id="alasan_<?= str_replace(' ','_',$opt['value']); ?>"
                                       value="<?= $opt['value']; ?>" required>
                                <label class="btn btn-outline-<?= $opt['color']; ?> w-100 rounded-3 py-3 d-flex flex-column align-items-center gap-1"
                                       for="alasan_<?= str_replace(' ','_',$opt['value']); ?>"
                                       style="font-size:0.82rem; font-weight:600;">
                                    <i class="fa-solid <?= $opt['icon']; ?> fa-lg"></i>
                                    <?= $opt['value']; ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2. Keterangan Tambahan (opsional) -->
                    <div class="mb-4">
                        <label for="pulang_awal_keterangan" class="form-label fw-semibold small text-slate-700 text-uppercase">
                            Keterangan Tambahan
                            <span class="text-muted fw-normal">(opsional)</span>
                        </label>
                        <textarea class="form-control rounded-3" id="pulang_awal_keterangan"
                                  name="pulang_awal_keterangan" rows="3"
                                  placeholder="Contoh: Perlu mengantar keluarga ke RS, akan kembali besok..."
                                  style="font-size:0.875rem; resize:none;"></textarea>
                    </div>

                    <!-- 3. Upload Bukti (opsional) -->
                    <div class="mb-1">
                        <label for="pulang_awal_bukti" class="form-label fw-semibold small text-slate-700 text-uppercase">
                            Bukti Pendukung
                            <span class="text-muted fw-normal">(opsional — maks. 2 MB)</span>
                        </label>
                        <input type="file" class="form-control rounded-3" id="pulang_awal_bukti"
                               name="pulang_awal_bukti"
                               accept=".jpg,.jpeg,.png,.pdf"
                               style="font-size:0.875rem;">
                        <div class="form-text text-muted" style="font-size:0.76rem;">
                            <i class="fa-solid fa-info-circle me-1"></i>
                            Format: JPG, JPEG, PNG, atau PDF. Ukuran maks. 2 MB.
                        </div>

                        <!-- Preview Pratinjau Gambar -->
                        <div id="bukti-preview-wrap" class="mt-2 d-none">
                            <img id="bukti-preview-img" src="#" alt="Pratinjau"
                                 class="img-thumbnail rounded-3" style="max-height:120px; object-fit:cover;">
                        </div>
                    </div>

                </div><!-- /modal-body -->

                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> Batal
                    </button>
                    <button type="button" class="btn btn-warning text-white rounded-pill px-4 fw-semibold"
                            onclick="submitPulangAwal()">
                        <i class="fa-solid fa-paper-plane me-1"></i> Kirim & Absen Pulang
                    </button>
                </div>

            </form><!-- /form -->
        </div>
    </div>
</div>


<!-- ==============================================================================
     MODAL: KONFIRMASI ABSEN PULANG NORMAL
     Muncul jika jam sudah mencapai / melewati batas_pulang_awal
     ============================================================================== -->
<div class="modal fade" id="modalPulangNormal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body p-4 text-center">
                <i class="fa-solid fa-right-from-bracket fa-3x text-primary mb-3"></i>
                <h5 class="fw-bold text-slate-800 mb-2">Konfirmasi Absen Pulang</h5>
                <p class="text-muted small mb-4">
                    Apakah Anda yakin ingin mencatat absen pulang sekarang?
                </p>
                <form id="form-absen-pulang-normal"
                      action="<?= BASEURL; ?>/karyawan/absen_pulang"
                      method="POST">
                </form>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold"
                            onclick="document.getElementById('form-absen-pulang-normal').submit()">
                        Ya, Catat Pulang!
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ==============================================================================
     SKRIP INTEGRASI
     ============================================================================== -->
<script>
    // ── Data dari PHP ──────────────────────────────────────────────────────────
    const SERVER_TIME        = new Date("<?= $data['server_time']; ?>");
    const BATAS_PULANG_AWAL  = "<?= substr($data['batas_pulang_awal'], 0, 5); ?>"; // "HH:MM"
    const JAM_PULANG_NORMAL  = "<?= substr($data['jam_pulang_normal'], 0, 5); ?>"; // "HH:MM"
    const TOLERANSI_PULANG   = <?= (int)$data['toleransi_pulang']; ?>;             // menit

    // ── Jam Digital Real-Time ──────────────────────────────────────────────────
    let serverTime = new Date(SERVER_TIME);

    function updateClock() {
        serverTime.setSeconds(serverTime.getSeconds() + 1);

        const pad = (n) => String(n).padStart(2, '0');
        const clockEl = document.getElementById('real-clock');
        const dateEl  = document.getElementById('real-date');

        if (clockEl) clockEl.textContent = `${pad(serverTime.getHours())}:${pad(serverTime.getMinutes())}:${pad(serverTime.getSeconds())}`;
        if (dateEl)  dateEl.textContent  = serverTime.toLocaleDateString('id-ID', {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'
        });
    }
    setInterval(updateClock, 1000);
    updateClock();

    // ── Absen Masuk ───────────────────────────────────────────────────────────
    function confirmAbsen(type) {
        Swal.fire({
            title: 'Konfirmasi Absen Masuk',
            text:  'Apakah Anda yakin ingin mencatat absen masuk sekarang?',
            icon:  'question',
            showCancelButton:    true,
            confirmButtonColor:  '#10b981',
            cancelButtonColor:   '#64748b',
            confirmButtonText:   'Ya, Catat!',
            cancelButtonText:    'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-absen-masuk').submit();
            }
        });
    }

    // ── Absen Pulang: Deteksi Pulang Awal ────────────────────────────────────
    /**
     * Dipanggil saat tombol "Absen Pulang" ditekan.
     * Membandingkan waktu sekarang dengan batas_pulang_awal.
     * Jika lebih awal → tampilkan modal alasan.
     * Jika tepat/lewat → tampilkan konfirmasi sederhana.
     *
     * @param {string} batasPulangStr  Format "HH:MM" (dari PHP)
     */
    function handleAbsenPulang(batasPulangStr) {
        const now  = new Date(serverTime);   // clone live clock
        const [bh, bm] = batasPulangStr.split(':').map(Number);

        const batas = new Date(now);
        batas.setHours(bh, bm, 0, 0);

        if (now < batas) {
            // Jam sekarang SEBELUM batas → wajib isi alasan
            const selisihMs  = batas - now;
            const selisihMnt = Math.ceil(selisihMs / 60000);
            const modalEl    = document.getElementById('modalPulangAwal');

            // Tampilkan sisa waktu di alert dalam modal
            const alertEl = modalEl.querySelector('.alert-warning');
            if (alertEl) {
                alertEl.innerHTML =
                    `<i class="fa-solid fa-clock me-1"></i> ` +
                    `Anda akan pulang <strong>${selisihMnt} menit</strong> lebih awal dari jadwal ` +
                    `<strong>${JAM_PULANG_NORMAL} WIB</strong>. ` +
                    `Harap isi alasan dengan benar.`;
            }

            const modal = new bootstrap.Modal(modalEl);
            modal.show();
        } else {
            // Jam sekarang sudah mencapai / melewati batas → pulang normal
            const modal = new bootstrap.Modal(document.getElementById('modalPulangNormal'));
            modal.show();
        }
    }

    // ── Validasi & Submit Form Pulang Awal ────────────────────────────────────
    function submitPulangAwal() {
        const alasanEl = document.querySelector('input[name="pulang_awal_alasan"]:checked');
        if (!alasanEl) {
            Swal.fire({
                icon:  'warning',
                title: 'Alasan Wajib Diisi',
                text:  'Silakan pilih salah satu alasan pulang awal terlebih dahulu.',
                confirmButtonColor: '#f59e0b'
            });
            return;
        }
        // Konfirmasi sebelum submit
        Swal.fire({
            title:  'Konfirmasi Pulang Awal',
            html:   `Alasan: <strong>${alasanEl.value}</strong><br>Lanjutkan pencatatan absen pulang?`,
            icon:   'warning',
            showCancelButton:   true,
            confirmButtonColor: '#f59e0b',
            cancelButtonColor:  '#64748b',
            confirmButtonText:  'Ya, Kirim!',
            cancelButtonText:   'Periksa Lagi'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-absen-pulang-awal').submit();
            }
        });
    }

    // ── Pratinjau File Bukti ──────────────────────────────────────────────────
    document.getElementById('pulang_awal_bukti').addEventListener('change', function () {
        const previewWrap = document.getElementById('bukti-preview-wrap');
        const previewImg  = document.getElementById('bukti-preview-img');
        const file        = this.files[0];

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewWrap.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            previewWrap.classList.add('d-none');
            previewImg.src = '#';
        }
    });

    // ── Flash Message dari Controller (setelah redirect) ─────────────────────
    document.addEventListener("DOMContentLoaded", function () {
        <?php if (!empty($data['flash_message'])) : ?>
            Swal.fire({
                icon:               "<?= $data['flash_message']['status']; ?>",
                title:              "<?= $data['flash_message']['status'] === 'success' ? 'Berhasil!' : 'Gagal!'; ?>",
                text:               "<?= addslashes($data['flash_message']['message']); ?>",
                confirmButtonColor: "<?= $data['flash_message']['status'] === 'success' ? '#10b981' : '#ef4444'; ?>"
            });
        <?php endif; ?>
    });
</script>