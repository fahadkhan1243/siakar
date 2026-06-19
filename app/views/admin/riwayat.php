<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1 text-slate-800">Riwayat Kehadiran Lengkap</h4>
        <p class="text-muted small">Berikut adalah seluruh rekapitulasi data kehadiran Anda selama bekerja di instansi.</p>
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
                                <th class="text-center" style="width:50px;">No</th>
                                <th>Tanggal Presensi</th>
                                <th class="text-center">Jam Masuk</th>
                                <th class="text-center">Jam Keluar</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Keterangan Pulang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['riwayat'])) : ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fa-regular fa-folder-open fa-3x mb-3 d-block text-slate-300"></i>
                                        Belum memiliki histori presensi tersimpan di sistem.
                                    </td>
                                </tr>
                            <?php else : $no = 1; foreach ($data['riwayat'] as $r) : ?>
                                <tr>
                                    <td class="text-center text-muted"><?= $no++; ?></td>
                                    <td class="fw-semibold text-slate-700">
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
                                            case 'Hadir':    $badge_class = 'bg-success';          break;
                                            case 'Terlambat':$badge_class = 'bg-warning text-dark'; break;
                                            case 'Izin': case 'Sakit': case 'Cuti':
                                                             $badge_class = 'bg-info text-dark';    break;
                                            case 'Alfa':     $badge_class = 'bg-danger';            break;
                                        }
                                        ?>
                                        <span class="badge <?= $badge_class; ?> rounded-pill px-3 py-2 text-xs fw-semibold">
                                            <?= $r['status']; ?>
                                        </span>
                                    </td>
                                    <!-- Keterangan Pulang Awal -->
                                    <td class="text-center">
                                        <?php if (!empty($r['pulang_awal']) && $r['pulang_awal'] == 1) : ?>
                                            <button type="button"
                                                    class="btn btn-sm btn-warning btn-warning-soft rounded-pill px-2 py-1"
                                                    style="font-size:0.72rem;"
                                                    data-bs-toggle="popover"
                                                    data-bs-trigger="focus"
                                                    data-bs-placement="left"
                                                    data-bs-html="true"
                                                    title="<i class='fa-solid fa-clock-rotate-left me-1'></i> Detail Pulang Awal"
                                                    data-bs-content="
                                                        <strong>Alasan:</strong> <?= htmlspecialchars($r['pulang_awal_alasan'] ?? '-'); ?><br>
                                                        <strong>Keterangan:</strong> <?= nl2br(htmlspecialchars($r['pulang_awal_keterangan'] ?? '-')); ?>
                                                        <?php if (!empty($r['pulang_awal_bukti'])) : ?>
                                                            <br><strong>Bukti:</strong> <a href='<?= BASEURL; ?>/uploads/bukti_pulang_awal/<?= htmlspecialchars($r['pulang_awal_bukti']); ?>' target='_blank'>Lihat File</a>
                                                        <?php endif; ?>
                                                    ">
                                                <i class="fa-solid fa-arrow-left me-1"></i>
                                                <?= htmlspecialchars($r['pulang_awal_alasan'] ?? 'Pulang Awal'); ?>
                                            </button>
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

<script>
    // Aktifkan Bootstrap Popover untuk semua elemen yang memiliki data-bs-toggle="popover"
    document.addEventListener('DOMContentLoaded', function () {
        const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
        popoverTriggerList.forEach(el => new bootstrap.Popover(el, { sanitize: false }));
    });
</script>