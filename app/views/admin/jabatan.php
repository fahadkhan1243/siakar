<!-- ==============================================================================
-- VIEW JABATAN (UPDATED - GAJI POKOK REMOVED)
-- Panel Administrasi Data Master Jabatan dan Modal CRUD
-- ============================================================================== -->

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h4 class="fw-bold mb-1 text-slate-800">Manajemen Data Jabatan</h4>
            <p class="text-muted small">Kelola penugasan posisi struktural organisasi dan pembagian divisi karyawan.</p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalTambahJabatan">
            <i class="fa-solid fa-briefcase me-2"></i> Tambah Jabatan
        </button>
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
                                <th class="text-center" style="width: 70px;">No</th>
                                <th>Nama Jabatan / Divisi</th>
                                <th class="text-center" style="width: 200px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($data['jabatan'])) : ?>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-folder-open fa-3x mb-3 d-block text-slate-300"></i>
                                        Tidak ada data jabatan struktural terdaftar di database.
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; foreach ($data['jabatan'] as $j) : ?>
                                    <tr>
                                        <td class="text-center text-muted"><?= $no++; ?></td>
                                        <td>
                                            <span class="fw-bold text-slate-800 d-block"><?= htmlspecialchars($j['nama_jabatan']); ?></span>
                                            <small class="text-muted">Kode ID Referensi: JBT-<?= $j['id']; ?></small>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <!-- Tombol Edit Data -->
                                                <button type="button" 
                                                        onclick="isiModalEdit(<?= htmlspecialchars(json_encode($j)); ?>)" 
                                                        class="btn btn-sm btn-outline-primary rounded-pill px-3" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalEditJabatan" 
                                                        title="Ubah Jabatan">
                                                    <i class="fa-regular fa-edit me-1"></i> Edit
                                                </button>
                                                <!-- Tombol Hapus Data -->
                                                <button type="button" 
                                                        onclick="konfirmasiHapus(<?= $j['id']; ?>, '<?= htmlspecialchars($j['nama_jabatan']); ?>')" 
                                                        class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                                                        title="Hapus Jabatan">
                                                    <i class="fa-regular fa-trash-can me-1"></i> Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==============================================================================
-- MODAL 1: TAMBAH JABATAN BARU (GAJI POKOK REMOVED)
-- ============================================================================== -->
<div class="modal fade" id="modalTambahJabatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-briefcase me-2"></i>Tambah Posisi Jabatan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Menggunakan rute stabil tambah_jabatan -->
            <form action="<?= BASEURL; ?>/admin/tambah_jabatan" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="nama_jabatan" class="form-label fw-semibold small text-slate-700">NAMA JABATAN / DIVISI</label>
                        <input type="text" class="form-control" id="nama_jabatan" name="nama_jabatan" placeholder="Contoh: Staff IT, HRD, Keuangan..." required autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Jabatan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==============================================================================
-- MODAL 2: EDIT INFORMASI JABATAN (GAJI POKOK REMOVED)
-- ============================================================================== -->
<div class="modal fade" id="modalEditJabatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fa-regular fa-edit me-2"></i>Ubah Data Jabatan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Menggunakan rute stabil edit_jabatan -->
            <form action="<?= BASEURL; ?>/admin/edit_jabatan" method="POST">
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_nama_jabatan" class="form-label fw-semibold small text-slate-700">NAMA JABATAN / DIVISI</label>
                        <input type="text" class="form-control" id="edit_nama_jabatan" name="nama_jabatan" required>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Memasukkan data ke formulir ubah jabatan secara otomatis
    function isiModalEdit(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_nama_jabatan').value = data.nama_jabatan;
    }

    // Dialog Konfirmasi penghapusan jabatan menggunakan SweetAlert2
    function konfirmasiHapus(id, nama) {
        Swal.fire({
            title: 'Hapus Jabatan?',
            text: `Apakah Anda yakin ingin menghapus jabatan "${nama}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `<?= BASEURL; ?>/admin/hapus_jabatan/${id}`;
            }
        });
    }

    // Notifikasi Flash Message otomatis dari sesi Admin
    document.addEventListener("DOMContentLoaded", function() {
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