<!-- ==============================================================================
-- VIEW KELOLA DATA KARYAWAN (SIAKAR) - RECTANGLE BORDER EDITION
-- CRUD Karyawan, ganti foto profil, serta integrasi status akun pengguna
-- ============================================================================== -->

<div class="row mb-4">
    <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-slate-800">Manajemen Data Karyawan</h4>
            <p class="text-muted small mb-0">Kelola informasi biodata, status kerja, foto profil, dan kredensial login karyawan.</p>
        </div>
        <!-- Tombol Tambah Karyawan -->
        <button type="button" class="btn btn-primary rounded-pill px-4 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahKaryawan">
            <i class="fa-solid fa-user-plus me-1.5"></i> Tambah Karyawan Baru
        </button>
    </div>
</div>

<!-- ==============================================================================
-- STRUKTUR UTAMA: TABEL DATA KARYAWAN
-- ============================================================================== -->
<div class="card border-0 rounded-3 shadow-sm bg-white mb-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">No</th>
                        <th style="width: 80px;" class="text-center">Foto</th>
                        <th>Karyawan (NIK)</th>
                        <th>Kontak Telepon</th>
                        <th class="text-center" style="width: 220px;">Jabatan</th>
                        <th class="text-center" style="width: 130px;">Status</th>
                        <th class="text-center" style="width: 250px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['karyawan'])) : ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-regular fa-folder-open fa-3x d-block text-slate-300 mb-2"></i>
                                Belum ada data karyawan terdaftar di sistem.
                            </td>
                        </tr>
                    <?php else : $no = 1; foreach ($data['karyawan'] as $k) : ?>
                        <tr>
                            <!-- Nomor Urut -->
                            <td class="text-center text-muted fw-semibold"><?= $no++; ?></td>
                            
                            <!-- Foto Profil -->
                            <td class="text-center">
                                <?php 
                                $foto_name = !empty($k['foto']) ? $k['foto'] : 'default.png';
                                $upload_path = BASEURL . '/uploads/' . $foto_name;
                                ?>
                                <div class="position-relative d-inline-block">
                                    <img src="<?= $upload_path; ?>" 
                                         class="rounded-circle border border-slate-200" 
                                         style="width: 45px; height: 45px; object-fit: cover;" 
                                         alt="Profil"
                                         onerror="this.src='<?= BASEURL; ?>/uploads/default.png'">
                                    <!-- Tombol Ubah Foto Profil Instan -->
                                    <button type="button" 
                                            class="btn btn-xs btn-dark rounded-circle position-absolute bottom-0 end-0 p-1 d-flex align-items-center justify-content-center" 
                                            style="width: 18px; height: 18px; font-size: 0.55rem;"
                                            onclick="openModalFoto(<?= htmlspecialchars(json_encode($k)); ?>)"
                                            title="Ubah Foto">
                                        <i class="fa-solid fa-camera"></i>
                                    </button>
                                </div>
                            </td>

                            <!-- Informasi Karyawan (Nama & NIK) -->
                            <td>
                                <div class="fw-bold text-slate-800" style="font-size: 0.9rem;"><?= htmlspecialchars($k['nama']); ?></div>
                                <div class="text-muted text-xs">NIK: <span class="font-monospace fw-semibold"><?= $k['nik']; ?></span> | <?= htmlspecialchars($k['email']); ?></div>
                            </td>

                            <!-- Kontak Telepon -->
                            <td>
                                <span class="text-slate-600 font-monospace"><?= !empty($k['telepon']) ? $k['telepon'] : '-'; ?></span>
                            </td>

                            <!-- JABATAN KARYAWAN: DIKEMBALIKAN KE BENTUK PERSEGI PANJANG (ROUNDED-3) SEBELUMNYA -->
                            <td class="text-center">
                                <span class="d-inline-block fw-bold px-3 py-1.5 rounded-pill text-slate-700 bg-white" 
                                      style="border: 3px solid #64748b !important; font-size: 0.76rem; letter-spacing: 0.3px;">
                                    <i class="fa-solid fa-id-card-clip text-slate-500 me-1"></i>
                                    <?= htmlspecialchars($k['nama_jabatan'] ?? 'Belum Ditentukan'); ?>
                                </span>
                            </td>

                            <!-- Status Keaktifan -->
                            <td class="text-center">
                                <?php if ($k['status'] === 'Aktif') : ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-1.5 rounded-pill fw-semibold">
                                        <i class="fa-solid fa-circle-check me-1"></i> Aturan Aktif
                                    </span>
                                <?php else : ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-1.5 rounded-pill fw-semibold">
                                        <i class="fa-solid fa-circle-minus me-1"></i> Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Tombol Operasi Aksi (Edit, Akun, & Hapus) -->
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Edit Biodata Button -->
                                    <button type="button" 
                                            class="btn btn-sm btn-dark rounded-pill px-2.5 py-1 fw-semibold"
                                            onclick="openModalEdit(<?= htmlspecialchars(json_encode($k)); ?>)">
                                        <i class="fa-regular fa-pen-to-square"></i> Edit
                                    </button>
                                    
                                    <!-- Edit Kredensial Account Button -->
                                    <button type="button" 
                                            class="btn btn-sm btn-warning rounded-pill px-2.5 py-1 fw-semibold text-slate-800"
                                            onclick="openModalKredensial(<?= htmlspecialchars(json_encode($k)); ?>)"
                                            title="Atur Username & Password">
                                        <i class="fa-solid fa-key"></i> Akun
                                    </button>
                                    
                                    <!-- Delete Button -->
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 fw-semibold"
                                            onclick="konfirmasiHapus('<?= $k['id']; ?>', '<?= htmlspecialchars($k['nama']); ?>')">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==============================================================================
-- MODAL BOX 1: TAMBAH KARYAWAN BARU
-- ============================================================================== -->
<div class="modal fade" id="modalTambahKaryawan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-plus me-2"></i>Tambah Karyawan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/admin/tambah_karyawan" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="add_nik" class="form-label fw-semibold small text-slate-700">NOMOR INDUK KARYAWAN (NIK)</label>
                        <input type="text" class="form-control" id="add_nik" name="nik" placeholder="Contoh: 10990807" required>
                        <div class="form-text small text-muted">NIK ini akan otomatis digunakan sebagai Username login awal karyawan.</div>
                    </div>
                    <div class="mb-3">
                        <label for="add_nama" class="form-label fw-semibold small text-slate-700">NAMA LENGKAP</label>
                        <input type="text" class="form-control" id="add_nama" name="nama" placeholder="Masukkan nama lengkap karyawan..." required>
                    </div>
                    <div class="mb-3">
                        <label for="add_email" class="form-label fw-semibold small text-slate-700">EMAIL RESMI</label>
                        <input type="email" class="form-control" id="add_email" name="email" placeholder="Contoh: nama@domain.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="add_telepon" class="form-label fw-semibold small text-slate-700">KONTAK TELEPON / WA</label>
                        <input type="text" class="form-control" id="add_telepon" name="telepon" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="mb-3">
                        <label for="add_jabatan" class="form-label fw-semibold small text-slate-700">JABATAN DAN POSISI</label>
                        <select class="form-select" id="add_jabatan" name="jabatan_id" required>
                            <option value="" disabled selected>-- Pilih Jabatan --</option>
                            <?php foreach ($data['jabatan'] as $j) : ?>
                                <option value="<?= $j['id']; ?>"><?= $j['nama_jabatan']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Daftarkan Karyawan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==============================================================================
-- MODAL BOX 2: EDIT BIODATA KARYAWAN
-- ============================================================================== -->
<div class="modal fade" id="modalEditKaryawan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fa-regular fa-pen-to-square me-2"></i>Edit Biodata Karyawan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/admin/edit_karyawan" method="POST">
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_nik" class="form-label fw-semibold small text-slate-700">NOMOR INDUK KARYAWAN (NIK)</label>
                        <input type="text" class="form-control" id="edit_nik" name="nik" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nama" class="form-label fw-semibold small text-slate-700">NAMA LENGKAP</label>
                        <input type="text" class="form-control" id="edit_nama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label fw-semibold small text-slate-700">EMAIL RESMI</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_telepon" class="form-label fw-semibold small text-slate-700">KONTAK TELEPON / WA</label>
                        <input type="text" class="form-control" id="edit_telepon" name="telepon" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_jabatan" class="form-label fw-semibold small text-slate-700">JABATAN DAN POSISI</label>
                        <select class="form-select" id="edit_jabatan" name="jabatan_id" required>
                            <?php foreach ($data['jabatan'] as $j) : ?>
                                <option value="<?= $j['id']; ?>"><?= $j['nama_jabatan']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label fw-semibold small text-slate-700">STATUS KEAKTIFAN</label>
                        <select class="form-select" id="edit_status" name="status" required>
                            <option value="Aktif">Aktif (Aktif Akses SIAKAR)</option>
                            <option value="Nonaktif">Nonaktif (Blokir Akses SIAKAR)</option>
                        </select>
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

<!-- ==============================================================================
-- MODAL BOX 3: EDIT KREDENSIAL LOGIN AKUN
-- ============================================================================== -->
<div class="modal fade" id="modalEditKredensial" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-key me-2 text-warning"></i>Atur Akun Login Karyawan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/admin/edit_kredensial" method="POST" id="formKredensial">
                <input type="hidden" id="cred_karyawan_id" name="karyawan_id">
                <div class="modal-body p-4">
                    <!-- Info Nama Karyawan -->
                    <div class="alert alert-dark border-0 rounded-3 text-start mb-4" style="font-size: 0.85rem;">
                        <strong>Pemilik Akun :</strong> <span id="cred_nama_karyawan" class="fw-bold text-warning"></span>
                    </div>

                    <!-- Sunting Username -->
                    <div class="mb-3">
                        <label for="cred_username" class="form-label fw-semibold small text-slate-700">USERNAME LOGIN</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-user"></i></span>
                            <input type="text" class="form-control" id="cred_username" name="username" required 
                                   placeholder="Masukkan username login baru..." style="text-transform: lowercase;">
                        </div>
                        <div class="form-text small text-muted">Gunakan huruf kecil tanpa spasi (misalnya: fahadhariri).</div>
                    </div>

                    <!-- Sunting Kata Sandi -->
                    <div class="mb-3">
                        <label for="cred_password" class="form-label fw-semibold small text-slate-700">KATA SANDI BARU (OPSIONAL)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control" id="cred_password" name="password" minlength="6"
                                   placeholder="Ketik password baru jika ingin diubah...">
                        </div>
                        <div class="form-text small text-muted">Kosongkan kolom sandi ini jika Anda tidak ingin menyetel ulang sandi lama karyawan.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold text-slate-800">Perbarui Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==============================================================================
-- MODAL BOX 4: UBAH FOTO PROFIL KARYAWAN
-- ============================================================================== -->
<div class="modal fade" id="modalUbahFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-camera me-2"></i>Perbarui Foto Profil</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= BASEURL; ?>/admin/ubah_foto_karyawan" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="foto_id" name="id">
                <input type="hidden" id="current_foto" name="current_foto">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <span class="text-muted d-block small mb-2">Foto Saat Ini :</span>
                        <img id="preview_foto_lama" src="" class="rounded-circle border border-slate-200 shadow-sm" style="width: 100px; height: 100px; object-fit: cover;" alt="Foto Lama">
                    </div>
                    <div class="mb-3 text-start">
                        <label for="file_foto" class="form-label fw-semibold small text-slate-700">PILIH FILE FOTO BARU</label>
                        <input class="form-control" type="file" id="file_foto" name="foto_profil" accept=".jpg,.jpeg,.png" required>
                        <div class="form-text small text-muted">Format didukung: JPG, JPEG, PNG (Maksimal 2 MB).</div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Unggah & Terapkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModalEdit(data) {
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_nik').value = data.nik;
        document.getElementById('edit_nama').value = data.nama;
        document.getElementById('edit_email').value = data.email;
        document.getElementById('edit_telepon').value = data.telepon;
        document.getElementById('edit_jabatan').value = data.jabatan_id;
        document.getElementById('edit_status').value = data.status;

        const modal = new bootstrap.Modal(document.getElementById('modalEditKaryawan'));
        modal.show();
    }

    function openModalKredensial(data) {
        document.getElementById('cred_karyawan_id').value = data.id;
        document.getElementById('cred_nama_karyawan').textContent = data.nama;
        
        const currentUsername = data.username && data.username !== '' ? data.username : data.nik;
        document.getElementById('cred_username').value = currentUsername.toLowerCase();
        
        document.getElementById('cred_password').value = '';

        const modal = new bootstrap.Modal(document.getElementById('modalEditKredensial'));
        modal.show();
    }

    function openModalFoto(data) {
        document.getElementById('foto_id').value = data.id;
        document.getElementById('current_foto').value = data.foto || 'default.png';
        
        const currentFotoName = data.foto && data.foto !== '' ? data.foto : 'default.png';
        document.getElementById('preview_foto_lama').src = '<?= BASEURL; ?>/uploads/' + currentFotoName;

        const modal = new bootstrap.Modal(document.getElementById('modalUbahFoto'));
        modal.show();
    }

    function konfirmasiHapus(id, nama) {
        Swal.fire({
            title: 'Hapus Data Karyawan?',
            text: `Apakah Anda yakin ingin menghapus data ${nama}? Tindakan ini akan menghapus akun pengguna dan seluruh riwayat absensinya dari sistem secara permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus Permanen!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `<?= BASEURL; ?>/admin/hapus_karyawan/${id}`;
            }
        });
    }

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