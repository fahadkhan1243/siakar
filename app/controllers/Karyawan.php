<?php
// ==============================================================================
// KARYAWAN CONTROLLER (SIAKAR) — FITUR PULANG AWAL EDITION
// Update: absen_pulang kini cek toleransi jam pulang; jika lebih awal wajib isi
//         alasan (Izin/Sakit/Dinas Luar/Keperluan Mendadak) + bukti opsional.
// ==============================================================================

class Karyawan extends Controller {

    public function __construct() {
        Helper::startSession();
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Karyawan') {
            Helper::redirect('auth/login');
        }
    }

    // ==========================================================================
    // DASHBOARD UTAMA KARYAWAN
    // ==========================================================================
    public function dashboard() {
        $absensiModel    = $this->model('AbsensiModel');
        $karyawan_id     = $_SESSION['karyawan_id'];
        $tanggal_hari_ini = date('Y-m-d');

        $config_jam       = $absensiModel->getJamKerja();
        $absensi_hari_ini = $absensiModel->getAbsensiHariIni($karyawan_id, $tanggal_hari_ini);
        $riwayat_absen    = $absensiModel->getRiwayatAbsensiKaryawan($karyawan_id, 10);

        // Hitung batas pulang normal (jam_pulang - toleransi_pulang menit)
        $toleransi_pulang    = $config_jam['toleransi_pulang'] ?? 30;
        $jam_pulang_normal   = $config_jam['jam_pulang'];
        $batas_pulang_awal   = date('H:i:s', strtotime($jam_pulang_normal . ' -' . $toleransi_pulang . ' minutes'));

        $data = [
            'title'            => 'Dashboard Karyawan | SIAKAR',
            'aktif_menu'       => 'dashboard',
            'jam_config'       => $config_jam,
            'absen_hari_ini'   => $absensi_hari_ini,
            'riwayat'          => $riwayat_absen,
            'server_time'      => date('Y-m-d H:i:s'),
            'flash_message'    => $_SESSION['flash_message'] ?? null,
            // Data batas pulang untuk ditampilkan di view / JS
            'batas_pulang_awal'     => $batas_pulang_awal,       // H:i:s
            'toleransi_pulang'      => $toleransi_pulang,         // int (menit)
            'jam_pulang_normal'     => $jam_pulang_normal,        // H:i:s
        ];

        unset($_SESSION['flash_message']);

        $this->view('templates/header',   $data);
        $this->view('templates/sidebar',  $data);
        $this->view('karyawan/dashboard', $data);
        $this->view('templates/footer',   $data);
    }

    // ==========================================================================
    // PROSES ABSEN MASUK
    // ==========================================================================
    public function absen_masuk() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $absensiModel     = $this->model('AbsensiModel');
            $karyawan_id      = $_SESSION['karyawan_id'];
            $tanggal_hari_ini = date('Y-m-d');
            $jam_sekarang     = date('H:i:s');

            $sudah_absen = $absensiModel->getAbsensiHariIni($karyawan_id, $tanggal_hari_ini);

            if ($sudah_absen) {
                $_SESSION['flash_message'] = [
                    'status'  => 'error',
                    'message' => 'Anda sudah melakukan absen masuk hari ini.'
                ];
            } else {
                $jam_kerja      = $absensiModel->getJamKerja();
                $batas_toleransi = date('H:i:s', strtotime(
                    $jam_kerja['jam_masuk'] . ' +' . $jam_kerja['toleransi_keterlambatan'] . ' minutes'
                ));
                $status = ($jam_sekarang > $batas_toleransi) ? 'Terlambat' : 'Hadir';

                if ($absensiModel->absenMasuk($karyawan_id, $tanggal_hari_ini, $jam_sekarang, $status)) {
                    $nama = $_SESSION['nama'];
                    $absensiModel->insertLog(
                        $_SESSION['user_id'],
                        "$nama melakukan absen masuk ($status) pukul " . date('H:i', strtotime($jam_sekarang))
                    );
                    $_SESSION['flash_message'] = [
                        'status'  => 'success',
                        'message' => 'Absen masuk berhasil dicatat. Status: ' . $status . '.'
                    ];
                } else {
                    $_SESSION['flash_message'] = [
                        'status'  => 'error',
                        'message' => 'Gagal mencatat absen masuk. Silakan coba lagi.'
                    ];
                }
            }
        }
        Helper::redirect('karyawan/dashboard');
    }

    // ==========================================================================
    // PROSES ABSEN PULANG
    // Alur:
    //   1. Validasi sudah absen masuk & belum absen pulang.
    //   2. Cek apakah jam sekarang < batas_pulang_awal (jam_pulang - toleransi_pulang).
    //      → YA  : form alasan HARUS diisi (POST dari modal).
    //      → TIDAK: proses normal tanpa alasan.
    //   3. Simpan ke DB via absenPulang() atau absenPulangAwal().
    // ==========================================================================
    public function absen_pulang() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::redirect('karyawan/dashboard');
            return;
        }

        $absensiModel     = $this->model('AbsensiModel');
        $karyawan_id      = $_SESSION['karyawan_id'];
        $tanggal_hari_ini = date('Y-m-d');
        $jam_sekarang     = date('H:i:s');

        // ── Validasi dasar ────────────────────────────────────────────────────
        $absen_hari_ini = $absensiModel->getAbsensiHariIni($karyawan_id, $tanggal_hari_ini);

        if (!$absen_hari_ini || empty($absen_hari_ini['jam_masuk'])) {
            $_SESSION['flash_message'] = [
                'status'  => 'error',
                'message' => 'Anda belum melakukan absen masuk hari ini.'
            ];
            Helper::redirect('karyawan/dashboard');
            return;
        }

        if (!empty($absen_hari_ini['jam_keluar'])) {
            $_SESSION['flash_message'] = [
                'status'  => 'error',
                'message' => 'Anda sudah melakukan absen pulang hari ini.'
            ];
            Helper::redirect('karyawan/dashboard');
            return;
        }

        // ── Tentukan apakah ini pulang awal ───────────────────────────────────
        $jam_kerja         = $absensiModel->getJamKerja();
        $toleransi_pulang  = $jam_kerja['toleransi_pulang'] ?? 30;
        $jam_pulang_normal = $jam_kerja['jam_pulang'];

        // Batas: jam_pulang - toleransi_pulang menit
        $batas_pulang_awal = date('H:i:s', strtotime(
            $jam_pulang_normal . ' -' . $toleransi_pulang . ' minutes'
        ));

        $is_pulang_awal = ($jam_sekarang < $batas_pulang_awal);

        // ── Proses berdasarkan kondisi ────────────────────────────────────────
        if ($is_pulang_awal) {
            // Validasi: alasan WAJIB ada
            $alasan      = trim($_POST['pulang_awal_alasan']     ?? '');
            $keterangan  = trim($_POST['pulang_awal_keterangan'] ?? '');

            $alasan_valid = ['Izin', 'Sakit', 'Dinas Luar', 'Keperluan Mendadak'];

            if (empty($alasan) || !in_array($alasan, $alasan_valid)) {
                $_SESSION['flash_message'] = [
                    'status'  => 'error',
                    'message' => 'Pulang sebelum waktunya wajib menyertakan alasan yang valid.'
                ];
                Helper::redirect('karyawan/dashboard');
                return;
            }

            // ── Upload bukti (opsional) ───────────────────────────────────────
            $nama_file_bukti = null;

            if (isset($_FILES['pulang_awal_bukti']) && $_FILES['pulang_awal_bukti']['error'] === UPLOAD_ERR_OK) {
                $file_name = $_FILES['pulang_awal_bukti']['name'];
                $file_size = $_FILES['pulang_awal_bukti']['size'];
                $file_tmp  = $_FILES['pulang_awal_bukti']['tmp_name'];
                $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                $allowed = ['jpg', 'jpeg', 'png', 'pdf'];

                if (!in_array($file_ext, $allowed)) {
                    $_SESSION['flash_message'] = [
                        'status'  => 'error',
                        'message' => 'Format bukti tidak didukung! Gunakan JPG, JPEG, PNG, atau PDF.'
                    ];
                    Helper::redirect('karyawan/dashboard');
                    return;
                }

                if ($file_size > 2 * 1024 * 1024) {
                    $_SESSION['flash_message'] = [
                        'status'  => 'error',
                        'message' => 'Ukuran file bukti melebihi batas 2 MB.'
                    ];
                    Helper::redirect('karyawan/dashboard');
                    return;
                }

                // Tentukan direktori upload
                foreach (['uploads/bukti_pulang_awal/', 'public/uploads/bukti_pulang_awal/', '../public/uploads/bukti_pulang_awal/'] as $dir) {
                    if (is_dir($dir) || @mkdir($dir, 0777, true)) {
                        $upload_dir = $dir;
                        break;
                    }
                }

                $nama_file_bukti = "PULANG_" . $karyawan_id . "_" . date('Ymd_His') . "." . $file_ext;

                if (!move_uploaded_file($file_tmp, $upload_dir . $nama_file_bukti)) {
                    $_SESSION['flash_message'] = [
                        'status'  => 'error',
                        'message' => 'Gagal mengunggah file bukti ke server.'
                    ];
                    Helper::redirect('karyawan/dashboard');
                    return;
                }
            }

            // ── Simpan absen pulang awal ──────────────────────────────────────
            if ($absensiModel->absenPulangAwal(
                    $karyawan_id, $tanggal_hari_ini, $jam_sekarang,
                    $alasan, $keterangan, $nama_file_bukti
            )) {
                $nama    = $_SESSION['nama'];
                $jam_fmt = date('H:i', strtotime($jam_sekarang));
                $absensiModel->insertLog(
                    $_SESSION['user_id'],
                    "$nama melakukan absen pulang LEBIH AWAL pukul $jam_fmt (Alasan: $alasan)"
                );
                $_SESSION['flash_message'] = [
                    'status'  => 'success',
                    'message' => "Absen pulang dicatat pukul $jam_fmt WIB. Alasan: $alasan."
                ];
            } else {
                $_SESSION['flash_message'] = [
                    'status'  => 'error',
                    'message' => 'Gagal mencatat absen pulang awal. Silakan coba lagi.'
                ];
            }

        } else {
            // ── Pulang normal (tepat waktu / sesuai toleransi) ────────────────
            if ($absensiModel->absenPulang($karyawan_id, $tanggal_hari_ini, $jam_sekarang)) {
                $nama    = $_SESSION['nama'];
                $jam_fmt = date('H:i', strtotime($jam_sekarang));
                $absensiModel->insertLog(
                    $_SESSION['user_id'],
                    "$nama melakukan absen pulang pukul $jam_fmt"
                );
                $_SESSION['flash_message'] = [
                    'status'  => 'success',
                    'message' => "Absen pulang berhasil dicatat pukul $jam_fmt WIB. Sampai jumpa besok!"
                ];
            } else {
                $_SESSION['flash_message'] = [
                    'status'  => 'error',
                    'message' => 'Gagal mencatat absen pulang. Silakan coba lagi.'
                ];
            }
        }

        Helper::redirect('karyawan/dashboard');
    }

    // ==========================================================================
    // RIWAYAT KEHADIRAN
    // ==========================================================================
    public function riwayat() {
        $absensiModel = $this->model('AbsensiModel');
        $karyawan_id  = $_SESSION['karyawan_id'];

        $bulan = isset($_POST['bulan']) ? intval($_POST['bulan']) : intval(date('m'));
        $tahun = isset($_POST['tahun']) ? intval($_POST['tahun']) : intval(date('Y'));

        $daftar_riwayat = $absensiModel->getRiwayatAbsensiKaryawanByBulan($karyawan_id, $bulan, $tahun);

        $data = [
            'title'       => 'Riwayat Kehadiran Saya | SIAKAR',
            'aktif_menu'  => 'riwayat',
            'riwayat'     => $daftar_riwayat,
            'bulan_pilih' => $bulan,
            'tahun_pilih' => $tahun,
        ];

        $this->view('templates/header',  $data);
        $this->view('templates/sidebar', $data);
        $this->view('karyawan/riwayat',  $data);
        $this->view('templates/footer',  $data);
    }

    // ==========================================================================
    // PENGAJUAN DISPENSASI MANDIRI
    // ==========================================================================
    public function pengajuan() {
        $pengajuanModel    = $this->model('PengajuanModel');
        $karyawan_id       = $_SESSION['karyawan_id'];
        $riwayat_pengajuan = $pengajuanModel->getPengajuanByKaryawan($karyawan_id);

        $data = [
            'title'             => 'Pengajuan Dispensasi Mandiri | SIAKAR',
            'aktif_menu'        => 'pengajuan',
            'riwayat_pengajuan' => $riwayat_pengajuan,
            'flash_message'     => $_SESSION['flash_message'] ?? null,
        ];

        unset($_SESSION['flash_message']);

        $this->view('templates/header',    $data);
        $this->view('templates/sidebar',   $data);
        $this->view('karyawan/pengajuan',  $data);
        $this->view('templates/footer',    $data);
    }

    public function proses_tambah_pengajuan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $karyawan_id    = $_SESSION['karyawan_id'];
            $jenis          = Helper::sanitize($_POST['jenis']);
            $tanggal_mulai  = Helper::sanitize($_POST['tanggal_mulai']);
            $tanggal_selesai= Helper::sanitize($_POST['tanggal_selesai']);
            $alasan         = Helper::sanitize($_POST['alasan']);

            if ($tanggal_mulai > $tanggal_selesai) {
                $_SESSION['flash_message'] = [
                    'status'  => 'error',
                    'message' => 'Tanggal selesai tidak boleh mendahului tanggal mulai!'
                ];
                Helper::redirect('karyawan/pengajuan');
                return;
            }

            $nama_file_bukti = null;

            if (isset($_FILES['bukti_surat']) && $_FILES['bukti_surat']['error'] === 0) {
                $file_name = $_FILES['bukti_surat']['name'];
                $file_size = $_FILES['bukti_surat']['size'];
                $file_tmp  = $_FILES['bukti_surat']['tmp_name'];
                $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (!in_array($file_ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
                    $_SESSION['flash_message'] = [
                        'status'  => 'error',
                        'message' => 'Format file pendukung ditolak! Gunakan JPG, JPEG, PNG, atau PDF.'
                    ];
                    Helper::redirect('karyawan/pengajuan');
                    return;
                }

                if ($file_size > 2 * 1024 * 1024) {
                    $_SESSION['flash_message'] = [
                        'status'  => 'error',
                        'message' => 'Ukuran berkas melebihi kapasitas! Batas maksimal adalah 2 MB.'
                    ];
                    Helper::redirect('karyawan/pengajuan');
                    return;
                }

                foreach (['uploads/bukti_dispensasi/', 'public/uploads/bukti_dispensasi/', '../public/uploads/bukti_dispensasi/'] as $dir) {
                    if (is_dir($dir) || @mkdir($dir, 0777, true)) { $upload_dir = $dir; break; }
                }

                $nama_file_bukti = "BUKTI_" . strtoupper($jenis) . "_" . $karyawan_id . "_" . time() . "." . $file_ext;

                if (!move_uploaded_file($file_tmp, $upload_dir . $nama_file_bukti)) {
                    $_SESSION['flash_message'] = [
                        'status'  => 'error',
                        'message' => 'Gagal mengunggah berkas bukti ke server.'
                    ];
                    Helper::redirect('karyawan/pengajuan');
                    return;
                }
            }

            $data_insert = [
                'karyawan_id'     => $karyawan_id,
                'jenis'           => $jenis,
                'tanggal_mulai'   => $tanggal_mulai,
                'tanggal_selesai' => $tanggal_selesai,
                'alasan'          => $alasan,
                'bukti'           => $nama_file_bukti,
            ];

            $pengajuanModel = $this->model('PengajuanModel');
            $absensiModel   = $this->model('AbsensiModel');

            if ($pengajuanModel->insertPengajuan($data_insert)) {
                $nama = $_SESSION['nama'];
                $absensiModel->insertLog(
                    $_SESSION['user_id'],
                    "$nama mengajukan permohonan dispensasi $jenis ($tanggal_mulai s/d $tanggal_selesai)"
                );
                $_SESSION['flash_message'] = [
                    'status'  => 'success',
                    'message' => "Pengajuan $jenis berhasil diajukan dan sedang menunggu verifikasi HRD!"
                ];
            } else {
                $_SESSION['flash_message'] = [
                    'status'  => 'error',
                    'message' => 'Gagal mengirim pengajuan dispensasi.'
                ];
            }
        }
        Helper::redirect('karyawan/pengajuan');
    }
}