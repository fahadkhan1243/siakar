<?php
// ==============================================================================
// ADMIN CONTROLLER (SIAKAR) - PRE-ABSEN MENU RESTORATION EDITION
// Mengelola data statistik dashboard, log aktivitas, persetujuan dispensasi,
// manajemen data karyawan, kredensial, jabatan, jam kerja harian, dan laporan.
// ==============================================================================

class Admin extends Controller {

    public function __construct() {
        Helper::startSession();
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
            Helper::redirect('auth/login');
        }
    }

    public function dashboard() {
        $db = new Database();
        $data = [
            'title' => 'Dashboard Admin | SIAKAR',
            'aktif_menu' => 'dashboard'
        ];

        $db->query("SELECT COUNT(*) AS total FROM karyawan WHERE status = 'Aktif'");
        $data['total_karyawan'] = $db->single()['total'];

        $db->query("SELECT COUNT(*) AS total FROM users WHERE role = 'Admin'");
        $data['total_admin'] = $db->single()['total'];

        $db->query("SELECT COUNT(*) AS total FROM izin_cuti WHERE status = 'Pending'");
        $data['pending_persetujuan'] = $db->single()['total'];

        $tanggal_hari_ini = date('Y-m-d');
        $db->query("SELECT COUNT(*) AS total FROM absensi WHERE tanggal = :tgl AND status IN ('Hadir', 'Terlambat')");
        $db->bind(':tgl', $tanggal_hari_ini);
        $hadir_hari_ini = $db->single()['total'];

        if ($data['total_karyawan'] > 0) {
            $data['persentase_kehadiran'] = round(($hadir_hari_ini / $data['total_karyawan']) * 100);
        } else {
            $data['persentase_kehadiran'] = 0;
        }

        $db->query("SELECT l.*, u.username, u.role, k.nama 
                    FROM aktivitas_log l 
                    JOIN users u ON l.user_id = u.id 
                    LEFT JOIN karyawan k ON u.karyawan_id = k.id 
                    ORDER BY l.created_at DESC LIMIT 5");
        $data['logs'] = $db->resultSet();

        $minggu_ini = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = date('Y-m-d', strtotime("-$i days"));
            $label = date('d M', strtotime($tgl));
            
            $db->query("SELECT COUNT(*) AS total FROM absensi WHERE tanggal = :tgl AND status IN ('Hadir', 'Terlambat')");
            $db->bind(':tgl', $tgl);
            $jumlah_hadir = $db->single()['total'];

            $minggu_ini['labels'][] = $label;
            $minggu_ini['data'][] = $jumlah_hadir;
        }
        $data['grafik_mingguan'] = $minggu_ini;

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('admin/dashboard', $data);
        $this->view('templates/footer', $data);
    }

    public function pengajuan() {
        $pengajuanModel = $this->model('PengajuanModel');
        $daftar_pengajuan = $pengajuanModel->getAllPengajuan();

        $data = [
            'title' => 'Kelola Pengajuan Dispensasi | SIAKAR',
            'aktif_menu' => 'pengajuan',
            'pengajuan' => $daftar_pengajuan,
            'flash_message' => $_SESSION['flash_message'] ?? null
        ];

        unset($_SESSION['flash_message']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('admin/pengajuan', $data);
        $this->view('templates/footer', $data);
    }

    public function proses_status_pengajuan($id, $status_baru) {
        $pengajuanModel = $this->model('PengajuanModel');
        $absensiModel = $this->model('AbsensiModel');

        if (!in_array($status_baru, ['Disetujui', 'Ditolak'])) {
            $_SESSION['flash_message'] = [
                'status' => 'error',
                'message' => 'Status persetujuan tidak valid!'
            ];
            Helper::redirect('admin/pengajuan');
            return;
        }

        $detail = $pengajuanModel->getPengajuanById($id);
        if (!$detail) {
            $_SESSION['flash_message'] = [
                'status' => 'error',
                'message' => 'Data pengajuan tidak ditemukan!'
            ];
            Helper::redirect('admin/pengajuan');
            return;
        }

        $update = $pengajuanModel->updateStatus($id, $status_baru);

        if ($update) {
            $nama_karyawan = $detail['nama'];
            $jenis_pengajuan = $detail['jenis'];
            $admin_name = $_SESSION['nama'];

            $absensiModel->insertLog($_SESSION['user_id'], "$admin_name mengubah status pengajuan $jenis_pengajuan ($nama_karyawan) menjadi: $status_baru");

            if ($status_baru === 'Disetujui') {
                $start = new DateTime($detail['tanggal_mulai']);
                $end = new DateTime($detail['tanggal_selesai']);
                $end->modify('+1 day');

                $interval = new DateInterval('P1D');
                $daterange = new DatePeriod($start, $interval, $end);

                foreach ($daterange as $date) {
                    $tanggal_absen = $date->format('Y-m-d');
                    $hari_angka = date('N', strtotime($tanggal_absen));
                    if ($hari_angka >= 6) {
                        continue;
                    }
                    $pengajuanModel->insertAbsensiDispensasi($detail['karyawan_id'], $tanggal_absen, $jenis_pengajuan);
                }
            }

            $_SESSION['flash_message'] = [
                'status' => 'success',
                'message' => 'Status pengajuan ' . $nama_karyawan . ' berhasil diperbarui menjadi ' . $status_baru . '!'
            ];
        } else {
            $_SESSION['flash_message'] = [
                'status' => 'error',
                'message' => 'Gagal memperbarui status pengajuan!'
            ];
        }

        Helper::redirect('admin/pengajuan');
    }

    public function laporan() {
        $absensiModel = $this->model('AbsensiModel');
        $karyawanModel = $this->model('KaryawanModel');
        
        $bulan = isset($_POST['bulan']) ? intval($_POST['bulan']) : intval(date('m'));
        $tahun = isset($_POST['tahun']) ? intval($_POST['tahun']) : intval(date('Y'));
        
        $karyawan_id = isset($_POST['karyawan_id']) ? $_POST['karyawan_id'] : '';
        if ($karyawan_id === 'semua' || $karyawan_id === '') {
            $karyawan_id = null;
        }

        $matriks_rekap = $absensiModel->getMatriksBulanan($bulan, $tahun, $karyawan_id);
        $daftar_karyawan = $karyawanModel->getAllKaryawan();

        $data = [
            'title' => 'Rekap Absensi Karyawan | SIAKAR',
            'aktif_menu' => 'laporan',
            'rekap_data' => $matriks_rekap['karyawan_rekap'],
            'total_hari_kerja_kantor' => $matriks_rekap['total_hari_kerja_kantor'],
            'num_days' => $matriks_rekap['num_days'],
            'bulan_pilih' => $bulan,
            'tahun_pilih' => $tahun,
            'karyawan_pilih' => $karyawan_id,
            'daftar_karyawan' => $daftar_karyawan
        ];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('admin/laporan', $data);
        $this->view('templates/footer', $data);
    }

    // ==============================================================================
    // PENGAJUAN PULANG CEPAT (IZIN/SAKIT/KEPERLUAN SAAT PULANG AWAL)
    // ==============================================================================
    public function riwayat_pulang_awal() {
        $absensiModel = $this->model('AbsensiModel');
        $karyawanModel = $this->model('KaryawanModel');

        $bulan = isset($_POST['bulan']) ? intval($_POST['bulan']) : intval(date('m'));
        $tahun = isset($_POST['tahun']) ? intval($_POST['tahun']) : intval(date('Y'));

        $karyawan_id = isset($_POST['karyawan_id']) ? $_POST['karyawan_id'] : '';
        if ($karyawan_id === 'semua' || $karyawan_id === '') {
            $karyawan_id = null;
        }

        $nama_bulan_indo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $data = [
            'title' => 'Pengajuan Pulang Cepat | SIAKAR',
            'aktif_menu' => 'riwayat_pulang_awal',
            'pengajuan_pulang_awal' => $absensiModel->getPengajuanPulangAwal($bulan, $tahun, $karyawan_id),
            'daftar_karyawan' => $karyawanModel->getAllKaryawan(),
            'bulan_pilih' => $bulan,
            'tahun_pilih' => $tahun,
            'karyawan_pilih' => $karyawan_id,
            'nama_bulan_indo' => $nama_bulan_indo,
        ];

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('admin/riwayat_pulang_awal_admin', $data);
        $this->view('templates/footer', $data);
    }

    public function cetak_pdf_bulanan() {
        $absensiModel = $this->model('AbsensiModel');
        $karyawanModel = $this->model('KaryawanModel');

        $bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : intval(date('m'));
        $tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : intval(date('Y'));
        
        $karyawan_id = isset($_GET['karyawan_id']) ? $_GET['karyawan_id'] : '';
        if ($karyawan_id === 'semua' || $karyawan_id === '' || $karyawan_id === 'null') {
            $karyawan_id = null;
        }

        $matriks_rekap = $absensiModel->getMatriksBulanan($bulan, $tahun, $karyawan_id);
        
        $nama_karyawan_filter = 'Semua Karyawan';
        if ($karyawan_id !== null) {
            $karyawan_detail = $karyawanModel->getKaryawanById($karyawan_id);
            if ($karyawan_detail) {
                $nama_karyawan_filter = $karyawan_detail['nama'];
            }
        }

        $data = [
            'title' => 'Cetak Laporan Bulanan | SIAKAR',
            'rekap_data' => $matriks_rekap['karyawan_rekap'],
            'total_hari_kerja_kantor' => $matriks_rekap['total_hari_kerja_kantor'],
            'num_days' => $matriks_rekap['num_days'],
            'bulan_pilih' => $bulan,
            'tahun_pilih' => $tahun,
            'karyawan_filter' => $nama_karyawan_filter
        ];

        $this->view('admin/cetak_pdf_bulanan', $data);
    }

    // ==============================================================================
    // CETAK PDF (VIEW STANDALONE - cetak_pdf.php)
    // ==============================================================================
    public function cetak_pdf() {
        $absensiModel = $this->model('AbsensiModel');
        $karyawanModel = $this->model('KaryawanModel');

        $bulan = isset($_POST['bulan']) ? intval($_POST['bulan']) : intval(date('m'));
        $tahun = isset($_POST['tahun']) ? intval($_POST['tahun']) : intval(date('Y'));

        $karyawan_id = isset($_POST['karyawan_id']) ? $_POST['karyawan_id'] : '';
        if ($karyawan_id === 'semua' || $karyawan_id === '' || $karyawan_id === 'null') {
            $karyawan_id = null;
        }

        $matriks_rekap = $absensiModel->getMatriksBulanan($bulan, $tahun, $karyawan_id);

        $data = [
            'title' => 'Cetak Laporan Bulanan | SIAKAR',
            'rekap_data' => $matriks_rekap['karyawan_rekap'],
            'total_hari_kerja_kantor' => $matriks_rekap['total_hari_kerja_kantor'],
            'num_days' => $matriks_rekap['num_days'],
            'bulan_pilih' => $bulan,
            'tahun_pilih' => $tahun,
            'karyawan_pilih' => $karyawan_id,
            'dicetak_oleh' => $_SESSION['nama'] ?? 'Administrator',
            'waktu_cetak' => date('d F Y, H:i') . ' WIB'
        ];

        $this->view('admin/cetak_pdf', $data);
    }

    // ==============================================================================
    // JABATAN MANAGEMENT
    // ==============================================================================
    public function jabatan() {
        $jabatanModel = $this->model('JabatanModel');
        $data_jabatan = $jabatanModel->getAllJabatan();

        $data = [
            'title' => 'Kelola Jabatan Pegawai | SIAKAR',
            'aktif_menu' => 'jabatan',
            'jabatan' => $data_jabatan,
            'flash_message' => $_SESSION['flash_message'] ?? null
        ];

        unset($_SESSION['flash_message']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('admin/jabatan', $data);
        $this->view('templates/footer', $data);
    }

    public function tambah_jabatan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_jabatan = Helper::sanitize($_POST['nama_jabatan']);

            $jabatanModel = $this->model('JabatanModel');
            if ($jabatanModel->insertJabatan($nama_jabatan)) {
                $_SESSION['flash_message'] = ['status' => 'success', 'message' => 'Jabatan baru berhasil ditambahkan!'];
            } else {
                $_SESSION['flash_message'] = ['status' => 'error', 'message' => 'Gagal menambahkan jabatan baru.'];
            }
        }
        Helper::redirect('admin/jabatan');
    }

    public function edit_jabatan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = Helper::sanitize($_POST['id']);
            $nama_jabatan = Helper::sanitize($_POST['nama_jabatan']);

            $jabatanModel = $this->model('JabatanModel');
            if ($jabatanModel->updateJabatan($id, $nama_jabatan)) {
                $_SESSION['flash_message'] = ['status' => 'success', 'message' => 'Informasi jabatan berhasil diperbarui!'];
            } else {
                $_SESSION['flash_message'] = ['status' => 'error', 'message' => 'Gagal memperbarui data jabatan.'];
            }
        }
        Helper::redirect('admin/jabatan');
    }

    public function hapus_jabatan($id) {
        $jabatanModel = $this->model('JabatanModel');
        if ($jabatanModel->deleteJabatan($id)) {
            $_SESSION['flash_message'] = ['status' => 'success', 'message' => 'Data jabatan berhasil dihapus dari sistem.'];
        } else {
            $_SESSION['flash_message'] = ['status' => 'error', 'message' => 'Gagal menghapus data jabatan.'];
        }
        Helper::redirect('admin/jabatan');
    }

    // ==============================================================================
    // KARYAWAN MANAGEMENT
    // ==============================================================================
    public function karyawan() {
        $karyawanModel = $this->model('KaryawanModel');
        $jabatanModel = $this->model('JabatanModel');

        $data = [
            'title' => 'Kelola Data Karyawan | SIAKAR',
            'aktif_menu' => 'karyawan',
            'karyawan' => $karyawanModel->getAllKaryawan(),
            'jabatan' => $jabatanModel->getAllJabatan(),
            'flash_message' => $_SESSION['flash_message'] ?? null
        ];

        unset($_SESSION['flash_message']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('admin/karyawan', $data);
        $this->view('templates/footer', $data);
    }

    public function tambah_karyawan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nik = Helper::sanitize($_POST['nik']);
            $karyawanModel = $this->model('KaryawanModel');

            if ($karyawanModel->checkNikExists($nik)) {
                $_SESSION['flash_message'] = [
                    'status' => 'error',
                    'message' => 'Pendaftaran gagal! NIK ' . $nik . ' sudah terdaftar di sistem.'
                ];
                Helper::redirect('admin/karyawan');
                return;
            }

            $data_insert = [
                'nik' => $nik,
                'nama' => Helper::sanitize($_POST['nama']),
                'email' => Helper::sanitize($_POST['email']),
                'telepon' => Helper::sanitize($_POST['telepon']),
                'jabatan_id' => Helper::sanitize($_POST['jabatan_id'])
            ];

            if ($karyawanModel->insertKaryawan($data_insert)) {
                $_SESSION['flash_message'] = ['status' => 'success', 'message' => 'Karyawan baru dan akun pengguna berhasil didaftarkan!'];
            } else {
                $_SESSION['flash_message'] = ['status' => 'error', 'message' => 'Pendaftaran karyawan gagal dilakukan.'];
            }
        }
        Helper::redirect('admin/karyawan');
    }

    public function edit_karyawan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = Helper::sanitize($_POST['id']);
            $nik = Helper::sanitize($_POST['nik']);
            $nama = Helper::sanitize($_POST['nama']);
            $email = Helper::sanitize($_POST['email']);
            $telepon = Helper::sanitize($_POST['telepon']);
            $jabatan_id = Helper::sanitize($_POST['jabatan_id']);
            $status = Helper::sanitize($_POST['status']);

            $karyawanModel = $this->model('KaryawanModel');

            if ($karyawanModel->checkNikExists($nik, $id)) {
                $_SESSION['flash_message'] = [
                    'status' => 'error',
                    'message' => 'Gagal memperbarui! NIK ' . $nik . ' sudah digunakan oleh karyawan lain.'
                ];
                Helper::redirect('admin/karyawan');
                return;
            }

            $data_update = [
                'id' => $id,
                'nik' => $nik,
                'nama' => $nama,
                'email' => $email,
                'telepon' => $telepon,
                'jabatan_id' => $jabatan_id,
                'status' => $status
            ];

            if ($karyawanModel->updateKaryawan($data_update)) {
                $_SESSION['flash_message'] = [
                    'status' => 'success',
                    'message' => 'Biodata dan NIK login karyawan berhasil diperbarui secara aman!'
                ];
            } else {
                $_SESSION['flash_message'] = [
                    'status' => 'error',
                    'message' => 'Gagal memperbarui data karyawan.'
                ];
            }
        }
        Helper::redirect('admin/karyawan');
    }

    public function edit_kredensial() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $karyawan_id = Helper::sanitize($_POST['karyawan_id']);
            $username = str_replace(' ', '', Helper::sanitize($_POST['username']));
            $password = $_POST['password'] !== '' ? $_POST['password'] : null;

            $karyawanModel = $this->model('KaryawanModel');
            $absensiModel = $this->model('AbsensiModel');

            if ($karyawanModel->checkUsernameExists($username, $karyawan_id)) {
                $_SESSION['flash_message'] = [
                    'status' => 'error',
                    'message' => 'Penyuntingan gagal! Username "' . $username . '" sudah digunakan oleh akun lain.'
                ];
                Helper::redirect('admin/karyawan');
                return;
            }

            if ($karyawanModel->updateKredensial($karyawan_id, $username, $password)) {
                $detail_karyawan = $karyawanModel->getKaryawanById($karyawan_id);
                $nama_karyawan = $detail_karyawan ? $detail_karyawan['nama'] : 'Karyawan';
                
                $absensiModel->insertLog($_SESSION['user_id'], $_SESSION['nama'] . " memperbarui akun login untuk " . $nama_karyawan . " (Username: " . $username . ")");

                $_SESSION['flash_message'] = [
                    'status' => 'success',
                    'message' => 'Kredensial akun login ' . $nama_karyawan . ' berhasil diperbarui!'
                ];
            } else {
                $_SESSION['flash_message'] = [
                    'status' => 'error',
                    'message' => 'Gagal memperbarui data akun login.'
                ];
            }
        }
        Helper::redirect('admin/karyawan');
    }

    public function hapus_karyawan($id) {
        $karyawanModel = $this->model('KaryawanModel');
        if ($karyawanModel->deleteKaryawan($id)) {
            $_SESSION['flash_message'] = ['status' => 'success', 'message' => 'Data karyawan berhasil dihapus sepenuhnya.'];
        } else {
            $_SESSION['flash_message'] = ['status' => 'error', 'message' => 'Gagal menghapus data karyawan.'];
        }
        Helper::redirect('admin/karyawan');
    }

    public function ubah_foto_karyawan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $karyawan_id = Helper::sanitize($_POST['id']);
            $current_foto = Helper::sanitize($_POST['current_foto']);

            if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === 0) {
                $file_name = $_FILES['foto_profil']['name'];
                $file_size = $_FILES['foto_profil']['size'];
                $file_tmp = $_FILES['foto_profil']['tmp_name'];

                $allowed_extensions = ['jpg', 'jpeg', 'png'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, $allowed_extensions)) {
                    $_SESSION['flash_message'] = [
                        'status' => 'error',
                        'message' => 'Format file tidak didukung! Gunakan gambar JPG, JPEG, atau PNG.'
                    ];
                    Helper::redirect('admin/karyawan');
                    return;
                }

                if ($file_size > 2 * 1024 * 1024) {
                    $_SESSION['flash_message'] = [
                        'status' => 'error',
                        'message' => 'Kapasitas file terlalu besar! Maksimal ukuran adalah 2 MB.'
                    ];
                    Helper::redirect('admin/karyawan');
                    return;
                }

                $upload_dir = '';
                if (is_dir('uploads/')) {
                    $upload_dir = 'uploads/';
                } elseif (is_dir('public/uploads/')) {
                    $upload_dir = 'public/uploads/';
                } else {
                    $upload_dir = '../public/uploads/';
                }

                if (!is_dir($upload_dir) && $upload_dir !== '') {
                    mkdir($upload_dir, 0777, true);
                }

                $new_file_name = "KRY_" . $karyawan_id . "_" . time() . "." . $file_ext;

                if (move_uploaded_file($file_tmp, $upload_dir . $new_file_name)) {
                    $karyawanModel = $this->model('KaryawanModel');
                    
                    if ($karyawanModel->updateFoto($karyawan_id, $new_file_name)) {
                        
                        if ($current_foto !== 'default.png' && file_exists($upload_dir . $current_foto)) {
                            unlink($upload_dir . $current_foto);
                        }

                        if (isset($_SESSION['karyawan_id']) && $_SESSION['karyawan_id'] == $karyawan_id) {
                            $_SESSION['foto'] = $new_file_name;
                        }

                        $_SESSION['flash_message'] = [
                            'status' => 'success',
                            'message' => 'Foto profil karyawan berhasil diperbarui secara permanen!'
                        ];
                    } else {
                        $_SESSION['flash_message'] = [
                            'status' => 'error',
                            'message' => 'Gagal memperbarui entri foto di basis data.'
                        ];
                    }
                } else {
                    $_SESSION['flash_message'] = [
                        'status' => 'error',
                        'message' => 'Gagal memindahkan file ke folder penyimpanan server.'
                    ];
                }
            } else {
                $_SESSION['flash_message'] = [
                    'status' => 'error',
                    'message' => 'Silakan pilih berkas foto yang valid!'
                ];
            }
        }
        Helper::redirect('admin/karyawan');
    }

    // ==============================================================================
    // KONFIGURASI JAM KERJA
    // ==============================================================================
    public function jam_kerja() {
        $absensiModel = $this->model('AbsensiModel');
        $data_hari = $absensiModel->getAllHariKerja();

        $data = [
            'title' => 'Konfigurasi Jadwal Kantor | SIAKAR',
            'aktif_menu' => 'jam_kerja',
            'hari_kerja' => $data_hari,
            'flash_message' => $_SESSION['flash_message'] ?? null
        ];

        unset($_SESSION['flash_message']);

        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('admin/jam_kerja', $data);
        $this->view('templates/footer', $data);
    }

    public function simpan_jam_kerja() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $hari = Helper::sanitize($_POST['hari']);
            $status = Helper::sanitize($_POST['status']);
            
            $jam_masuk = ($status === 'Libur') ? '00:00:00' : Helper::sanitize($_POST['jam_masuk']);
            $jam_pulang = ($status === 'Libur') ? '00:00:00' : Helper::sanitize($_POST['jam_pulang']);
            $toleransi = ($status === 'Libur') ? 0 : intval(Helper::sanitize($_POST['toleransi_keterlambatan']));

            $absensiModel = $this->model('AbsensiModel');
            if ($absensiModel->updateHariKerja($hari, $status, $jam_masuk, $jam_pulang, $toleransi)) {
                $_SESSION['flash_message'] = [
                    'status' => 'success', 
                    'message' => "Aturan kerja untuk hari {$hari} berhasil diperbarui!"
                ];
            } else {
                $_SESSION['flash_message'] = [
                    'status' => 'error', 
                    'message' => "Gagal memperbarui konfigurasi jadwal hari {$hari}."
                ];
            }
        }
        Helper::redirect('admin/jam_kerja');
    }
}