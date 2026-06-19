<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-1 text-slate-800">Data Pengajuan Pulang Cepat Karyawan</h4>
        <p class="text-muted small">Daftar pengajuan izin / sakit / keperluan saat karyawan mengajukan pulang lebih awal.</p>
    </div>
</div>

<?php $nama_bulan_indo = $data['nama_bulan_indo']; ?>

<!-- Filter -->
<div class="card border-0 rounded-3 shadow-sm bg-white mb-3">
    <div class="card-body p-3">
        <form action="<?= BASEURL; ?>/admin/riwayat_pulang_awal" method="POST" class="row align-items-end g-2">
            <div class="col-12 col-md-3">
                <label for="bulan" class="form-label fw-bold small text-slate-700">BULAN</label>
                <select class="form-select" id="bulan" name="bulan">
                    <?php foreach ($nama_bulan_indo as $num => $nama) : ?>
                        <option value="<?= $num; ?>" <?= $num === ($data['bulan_pilih'] ?? date('n')) ? 'selected' : ''; ?>><?= $nama; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label for="tahun" class="form-label fw-bold small text-slate-700">TAHUN</label>
                <select class="form-select" id="tahun" name="tahun">
                    <?php
                    $current_year = intval(date('Y'));
                    for ($y = $current_year - 3; $y <= $current_year + 1; $y++) :
                    ?>
                        <option value="<?= $y; ?>" <?= $y === ($data['tahun_pilih'] ?? $current_year) ? 'selected' : ''; ?>><?= $y; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label for="karyawan_id" class="form-label fw-bold small text-slate-700">SARING PER KARYAWAN</label>
                <select class="form-select" id="karyawan_id" name="karyawan_id">
                    <option value="semua" <?= !isset($data['karyawan_pilih']) ? 'selected' : ''; ?>>-- Semua Karyawan --</option>
                    <?php foreach ($data['daftar_karyawan'] as $kar) : ?>
                        <option value="<?= $kar['id']; ?>" <?= (int)($data['karyawan_pilih'] ?? 0) === (int)$kar['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($kar['nama']); ?> (NIK: <?= $kar['nik']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary w-100 rounded-3 px-2 py-1 fw-semibold" style="font-size:0.82rem;">
                    <i class="fa-solid fa-filter me-1"></i> Saring
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 rounded-3 shadow-sm bg-white">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width:50px;">No</th>
                                <th>Nama Karyawan</th>
                                <th>Tanggal Presensi</th>
                                <th class="text-center">Jam Keluar</th>
                                <th>Alasan</th>
                                <th>Keterangan</th>
                                <th class="text-center">Bukti</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['pengajuan_pulang_awal'])) : ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa-regular fa-folder-open fa-3x mb-3 d-block text-slate-300"></i>
                                        Belum ada pengajuan pulang cepat pada periode ini.
                                    </td>
                                </tr>
                            <?php else : $no = 1; foreach ($data['pengajuan_pulang_awal'] as $r) : ?>
                                <tr>
                                    <td class="text-center text-muted"><?= $no++; ?></td>
                                    <td class="fw-semibold text-slate-700">
                                        <?= htmlspecialchars($r['nama_karyawan']); ?>
                                    </td>
                                    <td class="fw-semibold text-slate-700">
                                        <?= date('d F Y', strtotime($r['tanggal'])); ?>
                                    </td>
                                    <td class="text-center text-primary font-monospace fw-semibold">
                                        <?= $r['jam_keluar'] ? date('H:i', strtotime($r['jam_keluar'])) . ' WIB' : '-'; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 text-xs fw-semibold">
                                            <?= htmlspecialchars($r['pulang_awal_alasan'] ?? '-'); ?>
                                        </span>
                                    </td>
                                    <td class="text-slate-700" style="max-width: 320px; white-space: normal;">
                                        <?= nl2br(htmlspecialchars($r['pulang_awal_keterangan'] ?? '-')); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($r['pulang_awal_bukti'])) : ?>
                                            <a href="<?= BASEURL; ?>/uploads/bukti_pulang_awal/<?= htmlspecialchars($r['pulang_awal_bukti']); ?>"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1"
                                               style="font-size:0.72rem;">
                                                <i class="fa-solid fa-file-image me-1"></i> Lihat Bukti
                                            </a>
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