<!-- ==============================================================================
-- VIEW KELOLA PENGAJUAN DISPENSASI ADMIN (SIAKAR)
-- Menampilkan riwayat izin/sakit/cuti karyawan beserta preview dokumen bukti fisik
-- ============================================================================== -->

<?php
// Kalkulasi statistik sederhana untuk diletakkan pada kartu atas
$total_pending = 0;
$total_disetujui = 0;
$total_ditolak = 0;

foreach ($data['pengajuan'] as $p) {
    if ($p['status'] === 'Pending') $total_pending++;
    elseif ($p['status'] === 'Disetujui') $total_disetujui++;
    elseif ($p['status'] === 'Ditolak') $total_ditolak++;
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1 text-slate-800">Persetujuan Dispensasi Karyawan</h4>
        <p class="text-muted small">Tinjau berkas alasan, lampiran bukti fisik, dan tentukan status izin/sakit/cuti karyawan.</p>
    </div>
</div>

<!-- ==============================================================================
-- KARTU RINGKASAN STATISTIK STATUS PENGAJUAN
-- ============================================================================== -->
<div class="row g-3 mb-4">
    <!-- 1. Menunggu Verifikasi -->
    <div class="col-12 col-md-4">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.72rem;">Menunggu Verifikasi</span>
                    <h3 class="fw-bold text-warning mb-0 mt-1"><?= $total_pending; ?> <span class="fs-6 fw-normal text-muted">Pengajuan</span></h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="fa-solid fa-hourglass-half fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Pengajuan Disetujui -->
    <div class="col-12 col-md-4">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.72rem;">Disetujui Bulan Ini</span>
                    <h3 class="fw-bold text-success mb-0 mt-1"><?= $total_disetujui; ?> <span class="fs-6 fw-normal text-muted">Pengajuan</span></h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="fa-solid fa-check-double fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Pengajuan Ditolak -->
    <div class="col-12 col-md-4">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase d-block" style="font-size: 0.72rem;">Ditolak / Gugur</span>
                    <h3 class="fw-bold text-danger mb-0 mt-1"><?= $total_ditolak; ?> <span class="fs-6 fw-normal text-muted">Pengajuan</span></h3>
                </div>
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="fa-solid fa-circle-xmark fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==============================================================================
-- STRUKTUR UTAMA: DAFTAR DATA PENGAJUAN MASUK
-- ============================================================================== -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 rounded-3 shadow-sm bg-white p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 250px;">KARYAWAN</th>
                            <th>JENIS</th>
                            <th>PERIODE TANGGAL</th>
                            <th>ALASAN KETERANGAN</th>
                            <th class="text-center" style="width: 140px;">LAMPIRAN BUKTI</th>
                            <th class="text-center" style="width: 150px;">STATUS</th>
                            <th class="text-center" style="width: 180px;">AKSI TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['pengajuan'])) : ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fa-regular fa-folder-open fa-3x d-block text-slate-300 mb-2"></i>
                                    Tidak ada data pengajuan dispensasi dari karyawan.
                                </td>
                            </tr>
                        <?php else : foreach ($data['pengajuan'] as $p) : ?>
                            <tr>
                                <!-- Karyawan -->
                                <td>
                                    <div class="fw-bold text-slate-800"><?= htmlspecialchars($p['nama']); ?></div>
                                    <div class="text-muted text-xs">NIK: <?= $p['nik']; ?> | <?= htmlspecialchars($p['posisi']); ?></div>
                                </td>
                                
                                <!-- Jenis Dispensasi -->
                                <td>
                                    <?php if ($p['jenis'] === 'Sakit') : ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-2.5 py-1 rounded-pill fw-semibold">Sakit</span>
                                    <?php elseif ($p['jenis'] === 'Izin') : ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-2.5 py-1 rounded-pill fw-semibold">Izin</span>
                                    <?php else : ?>
                                        <span class="badge bg-purple bg-opacity-10 text-purple px-2.5 py-1 rounded-pill fw-semibold" style="color: #8b5cf6;">Cuti</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Periode Tanggal -->
                                <td>
                                    <div class="fw-semibold text-slate-800"><?= date('d M Y', strtotime($p['tanggal_mulai'])); ?></div>
                                    <div class="text-muted text-xs">s.d <?= date('d M Y', strtotime($p['tanggal_selesai'])); ?></div>
                                </td>
                                
                                <!-- Alasan -->
                                <td>
                                    <div class="text-slate-600 truncate" style="max-width: 200px;" title="<?= htmlspecialchars($p['alasan']); ?>">
                                        <?= htmlspecialchars($p['alasan']); ?>
                                    </div>
                                </td>
                                
                                <!-- Lampiran Bukti & Preview -->
                                <td class="text-center">
                                    <?php if (!empty($p['bukti'])) : ?>
                                        <button type="button" 
                                                class="btn btn-sm btn-dark rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1"
                                                onclick="previewBukti('<?= htmlspecialchars($p['bukti']); ?>', '<?= $p['jenis']; ?>', '<?= htmlspecialchars($p['nama']); ?>')">
                                            <i class="fa-solid fa-eye"></i> Lihat Bukti
                                        </button>
                                    <?php else : ?>
                                        <span class="text-muted text-xs font-italic">Tidak Ada Bukti</span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Status Badge -->
                                <td class="text-center">
                                    <?php if ($p['status'] === 'Pending') : ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-1.5 rounded-pill fw-semibold">
                                            <i class="fa-solid fa-hourglass-half me-1"></i> Pending
                                        </span>
                                    <?php elseif ($p['status'] === 'Disetujui') : ?>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-1.5 rounded-pill fw-semibold">
                                            <i class="fa-solid fa-check-double me-1"></i> Disetujui
                                        </span>
                                    <?php else : ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1.5 rounded-pill fw-semibold">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> Ditolak
                                        </span>
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Aksi Persetujuan -->
                                <td class="text-center">
                                    <?php if ($p['status'] === 'Pending') : ?>
                                        <div class="d-flex justify-content-center gap-1.5">
                                            <!-- Tombol Setujui -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-success rounded-pill px-3 py-1 fw-semibold"
                                                    onclick="konfirmasiAksi('<?= $p['id']; ?>', 'Disetujui', '<?= htmlspecialchars($p['nama']); ?>', '<?= $p['jenis']; ?>')">
                                                <i class="fa-solid fa-check me-1"></i> Setujui
                                            </button>
                                            
                                            <!-- Tombol Tolak -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold"
                                                    onclick="konfirmasiAksi('<?= $p['id']; ?>', 'Ditolak', '<?= htmlspecialchars($p['nama']); ?>', '<?= $p['jenis']; ?>')">
                                                <i class="fa-solid fa-xmark me-1"></i> Tolak
                                            </button>
                                        </div>
                                    <?php else : ?>
                                        <span class="text-muted small">- Selesai diproses -</span>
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

<!-- ==============================================================================
-- MODAL PENINJAU BUKTI INTERAKTIF (POP-UP PREVIEW)
-- ============================================================================== -->
<div class="modal fade" id="modalPreviewBukti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-paperclip me-2"></i>Peninjau Dokumen Bukti
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4 bg-light">
                <!-- Info Lampiran -->
                <div class="alert alert-dark border-0 rounded-3 text-start mb-3" style="font-size: 0.85rem;">
                    <strong>Pengirim :</strong> <span id="previewNama"></span> <br>
                    <strong>Pengajuan :</strong> <span id="previewJenis"></span> <br>
                    <strong>Nama Berkas :</strong> <span id="previewNamaFile" class="font-monospace text-xs text-slate-300"></span>
                </div>

                <!-- Kontainer Pratinjau Dinamis -->
                <div class="border border-slate-200 rounded-3 bg-white p-2 d-flex justify-content-center align-items-center" style="min-height: 250px;">
                    <!-- Skenario A: Untuk File Gambar (JPG, JPEG, PNG) -->
                    <img id="previewImage" src="" class="img-fluid rounded shadow-sm d-none" style="max-height: 480px; object-fit: contain;" alt="Bukti Lampiran Fisik">
                    
                    <!-- Skenario B: Untuk File PDF -->
                    <iframe id="previewPdf" src="" class="w-full d-none" style="height: 500px; border: none; width: 100%;"></iframe>
                </div>
            </div>
            <div class="modal-footer bg-light p-3">
                <!-- Tombol Unduh / Unduh Secara Paksa -->
                <a id="btnDownloadBukti" href="" download class="btn btn-primary rounded-pill px-4 fw-semibold">
                    <i class="fa-solid fa-download me-1.5"></i> Unduh Berkas
                </a>
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // ==============================================================================
    // LOGIKA PREVIEW BUKTI SECARA DINAMIS (MEMBEDAKAN GAMBAR & PDF)
    // ==============================================================================
    function previewBukti(fileName, jenis, namaKaryawan) {
        // Tentukan path direktori penyimpanan di server
        const baseUrl = '<?= BASEURL; ?>/uploads/bukti_dispensasi/';
        const fileUrl = baseUrl + fileName;
        
        // Elemen-elemen penampil pratinjau
        const imgEl = document.getElementById('previewImage');
        const pdfEl = document.getElementById('previewPdf');
        const dwnBtn = document.getElementById('btnDownloadBukti');
        
        // Bind Metadata Info
        document.getElementById('previewNama').textContent = namaKaryawan;
        document.getElementById('previewJenis').textContent = jenis;
        document.getElementById('previewNamaFile').textContent = fileName;
        
        // Set Action Unduh
        dwnBtn.href = fileUrl;

        // Reset display
        imgEl.classList.add('d-none');
        pdfEl.classList.add('d-none');
        imgEl.src = '';
        pdfEl.src = '';

        // Deteksi Ekstensi File
        const ext = fileName.split('.').pop().toLowerCase();

        if (ext === 'pdf') {
            // Skenario PDF: Gunakan Iframe
            pdfEl.src = fileUrl;
            pdfEl.classList.remove('d-none');
        } else if (['jpg', 'jpeg', 'png'].includes(ext)) {
            // Skenario Gambar: Gunakan Tag IMG
            imgEl.src = fileUrl;
            imgEl.classList.remove('d-none');
        }

        // Tampilkan Modal Bootstrap
        const modal = new bootstrap.Modal(document.getElementById('modalPreviewBukti'));
        modal.show();
    }

    // ==============================================================================
    // KONFIRMASI STATUS PERSETUJUAN MENGGUNAKAN SWEETALERT2
    // ==============================================================================
    function konfirmasiAksi(id, status, nama, jenis) {
        const titleText = status === 'Disetujui' ? 'Setujui Pengajuan?' : 'Tolak Pengajuan?';
        const confirmBtnCol = status === 'Disetujui' ? '#10b981' : '#ef4444';
        const textMessage = status === 'Disetujui' 
            ? `Apakah Anda yakin ingin menyetujui pengajuan ${jenis} milik ${nama}? Status kehadiran harian akan otomatis terisi dispensasi.`
            : `Apakah Anda yakin ingin menolak pengajuan ${jenis} milik ${nama}?`;

        Swal.fire({
            title: titleText,
            text: textMessage,
            icon: status === 'Disetujui' ? 'question' : 'warning',
            showCancelButton: true,
            confirmButtonText: status === 'Disetujui' ? 'Ya, Setujui!' : 'Ya, Tolak!',
            cancelButtonText: 'Batal',
            confirmButtonColor: confirmBtnCol,
            cancelButtonColor: '#6b7280'
        }).then((result) => {
            if (result.isConfirmed) {
                // Alihkan browser ke controller penanganan status di admin
                window.location.href = `<?= BASEURL; ?>/admin/proses_status_pengajuan/${id}/${status}`;
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Notifikasi SweetAlert2 Flash Message hasil eksekusi controller
        <?php if (!empty($data['flash_message'])) : ?>
            Swal.fire({
                icon: "<?= $data['flash_message']['status']; ?>",
                title: "<?= $data['flash_message']['status'] === 'success' ? 'Selesai!' : 'Gagal!'; ?>",
                text: "<?= $data['flash_message']['message']; ?>",
                confirmButtonColor: "<?= $data['flash_message']['status'] === 'success' ? '#10b981' : '#ef4444'; ?>"
            });
        <?php endif; ?>
    });
</script>