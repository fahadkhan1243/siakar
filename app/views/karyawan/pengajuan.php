<!-- ==============================================================================
-- VIEW PENGAJUAN DISPENSASI MANDIRI (SIAKAR)
-- Panel pengajuan izin, sakit, cuti mandiri bagi Karyawan dengan visualisasi status
-- ============================================================================== -->

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1 text-slate-800">Dispensasi Mandiri</h4>
        <p class="text-muted small">Ajukan izin, pemberitahuan sakit, atau cuti tahunan Anda secara digital tanpa hambatan.</p>
    </div>
</div>

<div class="row g-4">
    <!-- 1. FORM PENGAJUAN BARU (KIRI) -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 rounded-3 shadow-sm bg-white">
            <div class="card-header bg-dark text-white p-3 border-0">
                <h5 class="card-title fw-bold mb-0 d-flex align-items-center">
                    <i class="fa-solid fa-file-pen text-success me-2"></i> Formulir Dispensasi
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="<?= BASEURL; ?>/karyawan/proses_tambah_pengajuan" method="POST" enctype="multipart/form-data" id="formDispensasi">
                    
                    <!-- Pilihan Jenis Dispensasi -->
                    <div class="mb-3">
                        <label for="jenis" class="form-label fw-semibold small text-slate-700">JENIS DISPENSASI</label>
                        <select class="form-select" id="jenis" name="jenis" required>
                            <option value="" disabled selected>-- Pilih Jenis --</option>
                            <option value="Izin">Izin (Keperluan Penting)</option>
                            <option value="Sakit">Sakit (Butuh Istirahat)</option>
                            <option value="Cuti">Cuti Tahunan</option>
                        </select>
                    </div>

                    <!-- Tanggal Mulai -->
                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label fw-semibold small text-slate-700">TANGGAL MULAI</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required value="<?= date('Y-m-d'); ?>">
                    </div>

                    <!-- Tanggal Selesai -->
                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label fw-semibold small text-slate-700">TANGGAL SELESAI</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required value="<?= date('Y-m-d'); ?>">
                    </div>

                    <!-- Alasan Detail -->
                    <div class="mb-3">
                        <label for="alasan" class="form-label fw-semibold small text-slate-700">ALASAN DETAIL</label>
                        <textarea class="form-control" id="alasan" name="alasan" rows="3" placeholder="Tuliskan keterangan pendukung pengajuan secara jelas..." required></textarea>
                    </div>

                    <!-- Unggah Bukti Berkas -->
                    <div class="mb-4">
                        <label for="bukti_surat" class="form-label fw-semibold small text-slate-700">UNGGAH BUKTI SURAT PENDUKUNG</label>
                        <input class="form-control" type="file" id="bukti_surat" name="bukti_surat" accept=".jpg,.jpeg,.png,.pdf" required>
                        <div class="form-text small text-slate-400" style="font-size: 0.72rem;">* Format dokumen: JPG, PNG, atau PDF (Maks. 2 MB)</div>
                    </div>

                    <!-- Tombol Kirim -->
                    <button type="submit" class="btn btn-success w-full rounded-pill py-2 fw-semibold">
                        <i class="fa-regular fa-paper-plane me-1.5"></i> Kirim Pengajuan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- 2. RIWAYAT PENGAJUAN (KANAN) -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 rounded-3 shadow-sm bg-white h-100">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold text-slate-800 mb-0"><i class="fa-solid fa-clock-rotate-left text-success me-2"></i>Daftar Riwayat Dispensasi</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Jenis</th>
                                <th>Periode Tanggal</th>
                                <th class="text-center">Lampiran</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['riwayat_pengajuan'])) : ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fa-regular fa-folder-open fa-2x mb-2 d-block text-slate-300"></i>
                                        Belum ada riwayat dispensasi yang Anda ajukan.
                                    </td>
                                </tr>
                            <?php else : foreach ($data['riwayat_pengajuan'] as $rp) : ?>
                                <tr>
                                    <!-- Jenis Dispensasi -->
                                    <td>
                                        <span class="fw-bold text-slate-800 d-block"><?= $rp['jenis']; ?></span>
                                        <small class="text-muted text-xs truncate d-inline-block" style="max-width: 150px;" title="<?= htmlspecialchars($rp['alasan']); ?>">
                                            <?= htmlspecialchars($rp['alasan']); ?>
                                        </small>
                                    </td>
                                    
                                    <!-- Periode Tanggal -->
                                    <td>
                                        <div class="fw-semibold">
                                            <?= date('d M Y', strtotime($rp['tanggal_mulai'])); ?>
                                        </div>
                                        <div class="text-muted text-xs">
                                            s.d <?= date('d M Y', strtotime($rp['tanggal_selesai'])); ?>
                                        </div>
                                    </td>
                                    
                                    <!-- Lampiran Bukti Berkas -->
                                    <td class="text-center">
                                        <?php if (!empty($rp['bukti'])) : ?>
                                            <a href="<?= BASEURL; ?>/uploads/bukti_dispensasi/<?= $rp['bukti']; ?>" target="_blank" class="btn btn-xs btn-outline-dark rounded-pill px-2.5 py-1">
                                                <i class="fa-solid fa-paperclip me-1"></i> Berkas
                                            </a>
                                        <?php else : ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- Status Badge -->
                                    <td class="text-center">
                                        <?php if ($rp['status'] === 'Pending') : ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-1.5 rounded-pill fw-semibold">
                                                <i class="fa-solid fa-hourglass-half me-1"></i> Pending
                                            </span>
                                        <?php elseif ($rp['status'] === 'Disetujui') : ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-1.5 rounded-pill fw-semibold">
                                                <i class="fa-solid fa-check-double me-1"></i> Disetujui
                                            </span>
                                        <?php else : ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1.5 rounded-pill fw-semibold" title="Ditolak">
                                                <i class="fa-solid fa-circle-xmark me-1"></i> Ditolak
                                            </span>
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

<script>
    // Validasi Tanggal Real-Time Menggunakan JavaScript
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('formDispensasi');
        const tglMulai = document.getElementById('tanggal_mulai');
        const tglSelesai = document.getElementById('tanggal_selesai');

        form.addEventListener('submit', function(e) {
            if (tglMulai.value > tglSelesai.value) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Tanggal!',
                    text: 'Tanggal selesai tidak boleh mendahului tanggal mulai pengajuan.',
                    confirmButtonColor: '#ef4444'
                });
            }
        });

        // Notifikasi SweetAlert2 Flash Message
        <?php if (!empty($data['flash_message'])) : ?>
            Swal.fire({
                icon: "<?= $data['flash_message']['status']; ?>",
                title: "<?= $data['flash_message']['status'] === 'success' ? 'Berhasil!' : 'Gagal!'; ?>",
                text: "<?= $data['flash_message']['message']; ?>",
                confirmButtonColor: "<?= $data['flash_message']['status'] === 'success' ? '#10b981' : '#ef4444'; ?>"
            });
        <?php endif; ?>
    });
</script>