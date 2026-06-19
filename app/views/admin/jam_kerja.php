<!-- ==============================================================================
-- VIEW KONFIGURASI JAM ABSENSI & HARI KERJA (SIAKAR) — FITUR PULANG AWAL
-- Update: Tambah field Toleransi Pulang Awal pada modal pengaturan harian.
-- ============================================================================== -->

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1 text-slate-800">Pengaturan Jam Absensi & Hari Kerja</h4>
        <p class="text-muted small">Tentukan jam masuk, jam keluar, toleransi keterlambatan, toleransi pulang awal, serta tandai hari kerja/libur mingguan secara fleksibel.</p>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 rounded-3 shadow-sm bg-white">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:200px;">HARI</th>
                                <th class="text-center" style="width:140px;">STATUS</th>
                                <th class="text-center" style="width:170px;">JAM MASUK</th>
                                <th class="text-center" style="width:170px;">JAM PULANG</th>
                                <th class="text-center" style="width:140px;">TOL. MASUK</th>
                                <th class="text-center" style="width:140px;">TOL. PULANG</th>
                                <th class="text-center" style="width:120px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['hari_kerja'] as $d) : ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold text-slate-800 fs-5"><?= $d['hari']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($d['status'] === 'Kerja') : ?>
                                            <span class="badge bg-success bg-opacity-10 text-success fw-semibold px-3 py-2 rounded-pill" style="font-size:0.82rem;">
                                                <i class="fa-solid fa-briefcase me-1"></i> Kerja
                                            </span>
                                        <?php else : ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger fw-semibold px-3 py-2 rounded-pill" style="font-size:0.82rem;">
                                                <i class="fa-solid fa-mug-hot me-1"></i> Libur
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center font-monospace fw-bold fs-5 text-slate-700">
                                        <?= $d['status'] === 'Kerja' ? date('H:i', strtotime($d['jam_masuk'])) : '--:--'; ?>
                                    </td>
                                    <td class="text-center font-monospace fw-bold fs-5 text-slate-700">
                                        <?= $d['status'] === 'Kerja' ? date('H:i', strtotime($d['jam_pulang'])) : '--:--'; ?>
                                    </td>
                                    <!-- Toleransi Masuk -->
                                    <td class="text-center">
                                        <?php if ($d['status'] === 'Kerja') : ?>
                                            <span class="badge bg-warning bg-opacity-15 text-warning-emphasis fw-semibold px-3 py-2 rounded-pill" style="font-size:0.80rem;">
                                                <?= $d['toleransi']; ?> mnt
                                            </span>
                                        <?php else : ?>
                                            <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Toleransi Pulang -->
                                    <td class="text-center">
                                        <?php if ($d['status'] === 'Kerja') : ?>
                                            <span class="badge bg-info bg-opacity-15 text-info-emphasis fw-semibold px-3 py-2 rounded-pill" style="font-size:0.80rem;">
                                                <?= $d['toleransi_pulang'] ?? 30; ?> mnt
                                            </span>
                                        <?php else : ?>
                                            <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-dark rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1"
                                                onclick="openModalAtur(<?= htmlspecialchars(json_encode($d)); ?>)">
                                            <i class="fa-solid fa-sliders"></i> Atur
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Keterangan Toleransi Pulang -->
                <div class="mt-3 p-3 bg-light rounded-3" style="font-size:0.80rem; color:#64748b;">
                    <i class="fa-solid fa-circle-info me-1 text-info"></i>
                    <strong>Toleransi Pulang:</strong> Jumlah menit sebelum jam pulang yang masih dianggap tepat waktu.
                    Jika karyawan pulang sebelum batas ini, sistem akan meminta alasan (Izin / Sakit / Dinas Luar / Keperluan Mendadak).
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ==============================================================================
     MODAL: ATUR JADWAL HARI KERJA (Update: + Toleransi Pulang)
     ============================================================================== -->
<div class="modal fade" id="modalAturHari" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-clock-four me-2"></i>
                    Atur Jadwal Hari <span id="hari_title" class="text-success"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?= BASEURL; ?>/admin/simpan_jam_kerja" method="POST">
                <input type="hidden" id="atur_hari" name="hari">

                <div class="modal-body p-4">

                    <!-- 1. Status Hari -->
                    <div class="mb-4">
                        <label for="atur_status" class="form-label fw-semibold small text-slate-700 text-uppercase">
                            Status Operasional Hari
                        </label>
                        <select class="form-select" id="atur_status" name="status"
                                onchange="toggleFormInputs(this.value)" required>
                            <option value="Kerja">Hari Kerja (Aktif Absensi)</option>
                            <option value="Libur">Hari Libur (Bebas Absensi)</option>
                        </select>
                    </div>

                    <!-- Blok Waktu (tersembunyi saat Libur) -->
                    <div id="waktuBlock">

                        <!-- 2. Jam Masuk -->
                        <div class="mb-3">
                            <label for="atur_jam_masuk" class="form-label fw-semibold small text-slate-700 text-uppercase">
                                Jam Masuk Maksimal
                            </label>
                            <input type="time" class="form-control" id="atur_jam_masuk" name="jam_masuk" required>
                        </div>

                        <!-- 3. Jam Pulang -->
                        <div class="mb-3">
                            <label for="atur_jam_pulang" class="form-label fw-semibold small text-slate-700 text-uppercase">
                                Jam Pulang Kantor
                            </label>
                            <input type="time" class="form-control" id="atur_jam_pulang" name="jam_pulang" required>
                        </div>

                        <!-- 4. Toleransi Keterlambatan (masuk) -->
                        <div class="mb-3">
                            <label for="atur_toleransi" class="form-label fw-semibold small text-slate-700 text-uppercase">
                                Toleransi Keterlambatan Masuk (Menit)
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="atur_toleransi"
                                       name="toleransi_keterlambatan" min="0" max="120" required>
                                <span class="input-group-text bg-light text-muted">Menit</span>
                            </div>
                            <div class="form-text text-muted" style="font-size:0.76rem;">
                                Karyawan masuk dalam rentang ini masih berstatus "Hadir".
                            </div>
                        </div>

                        <!-- 5. Toleransi Pulang Awal (NEW) -->
                        <div class="mb-1">
                            <label for="atur_toleransi_pulang" class="form-label fw-semibold small text-slate-700 text-uppercase">
                                Toleransi Pulang Awal (Menit)
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="atur_toleransi_pulang"
                                       name="toleransi_pulang" min="0" max="240" required>
                                <span class="input-group-text bg-light text-muted">Menit</span>
                            </div>
                            <div class="form-text text-muted" style="font-size:0.76rem;">
                                <i class="fa-solid fa-circle-info me-1 text-info"></i>
                                Jika karyawan pulang <strong>lebih dari X menit sebelum</strong> jadwal pulang,
                                sistem otomatis meminta alasan. Contoh: isi <strong>30</strong> berarti karyawan
                                boleh pulang mulai <span id="preview-batas-pulang" class="fw-bold text-info">--:--</span> WIB tanpa alasan.
                            </div>
                        </div>

                    </div><!-- /waktuBlock -->
                </div><!-- /modal-body -->

                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        Simpan Konfigurasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    // ── Buka modal & isi data dari row terpilih ────────────────────────────────
    function openModalAtur(data) {
        document.getElementById('atur_hari').value   = data.hari;
        document.getElementById('hari_title').textContent = data.hari;
        document.getElementById('atur_status').value = data.status;

        const rawMasuk  = (data.jam_masuk  && data.jam_masuk  !== '00:00:00') ? data.jam_masuk.substring(0,5)  : '08:00';
        const rawPulang = (data.jam_pulang && data.jam_pulang !== '00:00:00') ? data.jam_pulang.substring(0,5) : '16:00';

        document.getElementById('atur_jam_masuk').value        = rawMasuk;
        document.getElementById('atur_jam_pulang').value       = rawPulang;
        document.getElementById('atur_toleransi').value        = data.toleransi  ?? 15;
        document.getElementById('atur_toleransi_pulang').value = data.toleransi_pulang ?? 30;

        toggleFormInputs(data.status);
        updatePreviewBatasPulang();

        const modal = new bootstrap.Modal(document.getElementById('modalAturHari'));
        modal.show();
    }

    // ── Toggle tampilan input jika hari libur ──────────────────────────────────
    function toggleFormInputs(status) {
        const waktuBlock = document.getElementById('waktuBlock');
        const inputs     = waktuBlock.querySelectorAll('input');

        if (status === 'Libur') {
            waktuBlock.style.opacity       = '0.3';
            waktuBlock.style.pointerEvents = 'none';
            inputs.forEach(i => i.required = false);
        } else {
            waktuBlock.style.opacity       = '1';
            waktuBlock.style.pointerEvents = 'auto';
            inputs.forEach(i => {
                if (i.id !== '') i.required = true;
            });
        }
    }

    // ── Preview batas pulang: jam_pulang - toleransi_pulang ────────────────────
    function updatePreviewBatasPulang() {
        const jamPulangEl   = document.getElementById('atur_jam_pulang');
        const toleransiEl   = document.getElementById('atur_toleransi_pulang');
        const previewEl     = document.getElementById('preview-batas-pulang');

        const [h, m] = (jamPulangEl.value || '00:00').split(':').map(Number);
        const tol    = parseInt(toleransiEl.value || 0, 10);

        const totalMnt  = h * 60 + m - tol;
        const bh = Math.floor(totalMnt / 60);
        const bm = totalMnt % 60;

        if (totalMnt < 0 || isNaN(bh)) {
            previewEl.textContent = '--:--';
        } else {
            previewEl.textContent =
                String(bh).padStart(2,'0') + ':' + String(bm < 0 ? 0 : bm).padStart(2,'0');
        }
    }

    document.getElementById('atur_jam_pulang').addEventListener('input', updatePreviewBatasPulang);
    document.getElementById('atur_toleransi_pulang').addEventListener('input', updatePreviewBatasPulang);

    // ── SweetAlert2 flash dari controller ─────────────────────────────────────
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