<?php
// ==============================================================================
// ABSENSI MODEL (SIAKAR) - FITUR PULANG AWAL EDITION
// Menangani fungsionalitas harian jam kerja, log aktivitas, dan rekap matriks
// Update: Tambah toleransi_pulang, alasan & bukti pulang lebih awal
// ==============================================================================

class AbsensiModel {
    private $db;
    private $table_absensi = 'absensi';
    private $table_hari    = 'hari_kerja';
    private $table_log     = 'aktivitas_log';

    public function __construct() {
        $this->db = new Database();
        $this->ensureTableExists();
    }

    private function ensureTableExists() {
        try {
            // Buat tabel hari_kerja jika belum ada (termasuk kolom toleransi_pulang)
            $sqlCreateTableHari = "CREATE TABLE IF NOT EXISTS `{$this->table_hari}` (
                `id`               INT AUTO_INCREMENT PRIMARY KEY,
                `hari`             VARCHAR(15) UNIQUE NOT NULL,
                `status`           ENUM('Kerja', 'Libur') NOT NULL DEFAULT 'Kerja',
                `jam_masuk`        TIME NOT NULL DEFAULT '08:00:00',
                `jam_pulang`       TIME NOT NULL DEFAULT '17:00:00',
                `toleransi`        INT NOT NULL DEFAULT 15,
                `toleransi_pulang` INT NOT NULL DEFAULT 30
                    COMMENT 'Toleransi menit sebelum jam pulang yang masih dianggap normal'
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($sqlCreateTableHari);
            $this->db->execute();

            // Tambah kolom toleransi_pulang jika belum ada (upgrade dari versi lama)
            try {
                $this->db->query("ALTER TABLE `{$this->table_hari}` 
                                  ADD COLUMN `toleransi_pulang` INT NOT NULL DEFAULT 30
                                  COMMENT 'Toleransi menit sebelum jam pulang yang masih dianggap normal'");
                $this->db->execute();
            } catch (Exception $e) {
                // Kolom sudah ada, abaikan
            }

            // Tambah kolom pulang awal di tabel absensi jika belum ada
            $kolom_baru = [
                "ADD COLUMN `pulang_awal` TINYINT(1) NOT NULL DEFAULT 0 
                    COMMENT '1 = pulang lebih awal dari jadwal' AFTER `jam_keluar`",
                "ADD COLUMN `pulang_awal_alasan` VARCHAR(100) DEFAULT NULL 
                    COMMENT 'Kategori alasan pulang awal' AFTER `pulang_awal`",
                "ADD COLUMN `pulang_awal_keterangan` TEXT DEFAULT NULL 
                    COMMENT 'Keterangan tambahan alasan pulang awal' AFTER `pulang_awal_alasan`",
                "ADD COLUMN `pulang_awal_bukti` VARCHAR(255) DEFAULT NULL 
                    COMMENT 'Nama file bukti pendukung' AFTER `pulang_awal_keterangan`",
            ];
            foreach ($kolom_baru as $ddl) {
                try {
                    $this->db->query("ALTER TABLE `{$this->table_absensi}` {$ddl}");
                    $this->db->execute();
                } catch (Exception $e) {
                    // Kolom sudah ada, abaikan
                }
            }

            // Seed data awal hari kerja jika tabel kosong
            $this->db->query("SELECT COUNT(*) as total FROM `{$this->table_hari}`");
            $count = $this->db->single()['total'];

            if ($count < 7) {
                $this->db->query("TRUNCATE TABLE `{$this->table_hari}`");
                $this->db->execute();

                $days = [
                    ['Senin',  'Kerja', '08:00:00', '16:00:00', 15, 30],
                    ['Selasa', 'Kerja', '08:00:00', '16:00:00', 15, 30],
                    ['Rabu',   'Kerja', '08:00:00', '16:00:00', 15, 30],
                    ['Kamis',  'Kerja', '08:00:00', '16:00:00', 15, 30],
                    ['Jumat',  'Kerja', '08:00:00', '15:30:00', 15, 30],
                    ['Sabtu',  'Libur', '00:00:00', '00:00:00',  0,  0],
                    ['Minggu', 'Libur', '00:00:00', '00:00:00',  0,  0],
                ];

                foreach ($days as $d) {
                    $this->db->query("INSERT INTO `{$this->table_hari}` 
                                      (`hari`,`status`,`jam_masuk`,`jam_pulang`,`toleransi`,`toleransi_pulang`) 
                                      VALUES (:hari,:status,:jam_masuk,:jam_pulang,:toleransi,:toleransi_pulang)");
                    $this->db->bind(':hari',             $d[0]);
                    $this->db->bind(':status',           $d[1]);
                    $this->db->bind(':jam_masuk',        $d[2]);
                    $this->db->bind(':jam_pulang',       $d[3]);
                    $this->db->bind(':toleransi',        $d[4]);
                    $this->db->bind(':toleransi_pulang', $d[5]);
                    $this->db->execute();
                }
            }
        } catch (Exception $e) {
            // silent
        }
    }

    // --------------------------------------------------------------------------
    // QUERY DASAR
    // --------------------------------------------------------------------------

    public function getAbsensiHariIni($karyawan_id, $tanggal) {
        $this->db->query("SELECT * FROM {$this->table_absensi} 
                          WHERE karyawan_id = :karyawan_id AND tanggal = :tanggal");
        $this->db->bind(':karyawan_id', $karyawan_id);
        $this->db->bind(':tanggal',     $tanggal);
        return $this->db->single();
    }

    public function absenMasuk($karyawan_id, $tanggal, $jam_masuk, $status, 
                               $latitude = null, $longitude = null, $foto = null) {
        $this->db->query("INSERT INTO {$this->table_absensi} 
                          (karyawan_id, tanggal, jam_masuk, status) 
                          VALUES (:karyawan_id, :tanggal, :jam_masuk, :status)");
        $this->db->bind(':karyawan_id', $karyawan_id);
        $this->db->bind(':tanggal',     $tanggal);
        $this->db->bind(':jam_masuk',   $jam_masuk);
        $this->db->bind(':status',      $status);
        return $this->db->execute();
    }

    // --------------------------------------------------------------------------
    // ABSEN PULANG — versi baru dengan dukungan alasan & bukti pulang awal
    // --------------------------------------------------------------------------

    /**
     * Catat absen pulang normal (tepat waktu atau dalam toleransi).
     */
    public function absenPulang($karyawan_id, $tanggal, $jam_pulang) {
        $this->db->query("UPDATE {$this->table_absensi} 
                          SET jam_keluar    = :jam_keluar,
                              pulang_awal   = 0
                          WHERE karyawan_id = :karyawan_id AND tanggal = :tanggal");
        $this->db->bind(':jam_keluar',  $jam_pulang);
        $this->db->bind(':karyawan_id', $karyawan_id);
        $this->db->bind(':tanggal',     $tanggal);
        return $this->db->execute();
    }

    /**
     * Catat absen pulang LEBIH AWAL beserta alasan dan file bukti pendukung.
     *
     * @param int    $karyawan_id
     * @param string $tanggal
     * @param string $jam_pulang         Format H:i:s
     * @param string $alasan             Salah satu: Izin|Sakit|Dinas Luar|Keperluan Mendadak
     * @param string $keterangan         Keterangan bebas dari karyawan
     * @param string|null $nama_file_bukti  Nama file yang sudah diupload (atau null)
     * @return bool
     */
    public function absenPulangAwal($karyawan_id, $tanggal, $jam_pulang,
                                    $alasan, $keterangan, $nama_file_bukti = null) {
        $this->db->query("UPDATE {$this->table_absensi} 
                          SET jam_keluar            = :jam_keluar,
                              pulang_awal           = 1,
                              pulang_awal_alasan    = :alasan,
                              pulang_awal_keterangan = :keterangan,
                              pulang_awal_bukti     = :bukti
                          WHERE karyawan_id = :karyawan_id AND tanggal = :tanggal");
        $this->db->bind(':jam_keluar',  $jam_pulang);
        $this->db->bind(':alasan',      $alasan);
        $this->db->bind(':keterangan',  $keterangan);
        $this->db->bind(':bukti',       $nama_file_bukti);
        $this->db->bind(':karyawan_id', $karyawan_id);
        $this->db->bind(':tanggal',     $tanggal);
        return $this->db->execute();
    }

    // --------------------------------------------------------------------------
    // PENGAJUAN PULANG AWAL (UNTUK ADMIN)
    // --------------------------------------------------------------------------

    /**
     * Mengambil daftar pengajuan pulang cepat (izin/sakit/keperluan saat pulang)
     * beserta nama karyawan, dengan filter bulan, tahun, dan opsional karyawan_id.
     */
    public function getPengajuanPulangAwal($bulan, $tahun, $karyawan_id = null) {
        $sql = "SELECT a.tanggal, a.jam_keluar, a.pulang_awal_alasan, 
                       a.pulang_awal_keterangan, a.pulang_awal_bukti,
                       k.nama AS nama_karyawan
                FROM {$this->table_absensi} a
                JOIN karyawan k ON k.id = a.karyawan_id
                WHERE a.pulang_awal = 1
                  AND MONTH(a.tanggal) = :bulan
                  AND YEAR(a.tanggal)  = :tahun";

        if ($karyawan_id !== null && $karyawan_id !== '') {
            $sql .= " AND a.karyawan_id = :karyawan_id";
        }

        $sql .= " ORDER BY a.tanggal DESC";

        $this->db->query($sql);
        $this->db->bind(':bulan', $bulan);
        $this->db->bind(':tahun', $tahun);
        if ($karyawan_id !== null && $karyawan_id !== '') {
            $this->db->bind(':karyawan_id', $karyawan_id);
        }

        return $this->db->resultSet();
    }

    // --------------------------------------------------------------------------
    // RIWAYAT
    // --------------------------------------------------------------------------

    public function getRiwayatAbsensiKaryawan($karyawan_id, $limit = 7) {
        $this->db->query("SELECT * FROM {$this->table_absensi} 
                          WHERE karyawan_id = :karyawan_id 
                          ORDER BY tanggal DESC LIMIT :limit");
        $this->db->bind(':karyawan_id', $karyawan_id);
        $this->db->bind(':limit',       $limit);
        return $this->db->resultSet();
    }

    public function getRiwayatAbsensiKaryawanByBulan($karyawan_id, $bulan, $tahun) {
        $this->db->query("SELECT * FROM {$this->table_absensi} 
                          WHERE karyawan_id = :karyawan_id 
                            AND MONTH(tanggal) = :bulan 
                            AND YEAR(tanggal)  = :tahun 
                          ORDER BY tanggal DESC");
        $this->db->bind(':karyawan_id', $karyawan_id);
        $this->db->bind(':bulan',       $bulan);
        $this->db->bind(':tahun',       $tahun);
        return $this->db->resultSet();
    }

    // --------------------------------------------------------------------------
    // JAM KERJA & HARI KERJA
    // --------------------------------------------------------------------------

    public function getHariIniIndo() {
        $hari = date('D');
        $map  = [
            'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu',
            'Thu' => 'Kamis', 'Fri' => 'Jumat',  'Sat' => 'Sabtu', 'Sun' => 'Minggu'
        ];
        return $map[$hari] ?? 'Senin';
    }

    public function getJamKerja() {
        $hari_ini = $this->getHariIniIndo();
        try {
            $this->db->query("SELECT * FROM {$this->table_hari} WHERE hari = :hari");
            $this->db->bind(':hari', $hari_ini);
            $result = $this->db->single();

            if ($result) {
                // Alias backward-compat
                $result['toleransi_keterlambatan'] = $result['toleransi'];
                // Default toleransi_pulang jika kolom belum ada di DB lama
                $result['toleransi_pulang'] = $result['toleransi_pulang'] ?? 30;
                return $result;
            }
        } catch (Exception $e) {
            // fallback
        }

        return [
            'jam_masuk'              => '08:00:00',
            'jam_pulang'             => '17:00:00',
            'toleransi'              => 15,
            'toleransi_keterlambatan'=> 15,
            'toleransi_pulang'       => 30,
            'status'                 => 'Kerja',
        ];
    }

    public function getAllHariKerja() {
        $this->db->query("SELECT * FROM {$this->table_hari} 
                          ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')");
        return $this->db->resultSet();
    }

    public function updateHariKerja($hari, $status, $jam_masuk, $jam_pulang, 
                                     $toleransi, $toleransi_pulang = 30) {
        try {
            $this->db->query("UPDATE {$this->table_hari} 
                              SET status           = :status,
                                  jam_masuk        = :jam_masuk,
                                  jam_pulang       = :jam_pulang,
                                  toleransi        = :toleransi,
                                  toleransi_pulang = :toleransi_pulang
                              WHERE hari = :hari");
            $this->db->bind(':status',           $status);
            $this->db->bind(':jam_masuk',        $jam_masuk);
            $this->db->bind(':jam_pulang',        $jam_pulang);
            $this->db->bind(':toleransi',        $toleransi);
            $this->db->bind(':toleransi_pulang', $toleransi_pulang);
            $this->db->bind(':hari',             $hari);
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    // --------------------------------------------------------------------------
    // MATRIKS BULANAN
    // --------------------------------------------------------------------------

    public function getMatriksBulanan($bulan, $tahun, $karyawan_id = null) {
        $sqlKaryawan  = "SELECT k.id, k.nik, k.nama, j.nama_jabatan AS posisi 
                         FROM karyawan k 
                         LEFT JOIN jabatan j ON k.jabatan_id = j.id 
                         WHERE k.status = 'Aktif'";
        if ($karyawan_id !== null && $karyawan_id !== '') {
            $sqlKaryawan .= " AND k.id = :karyawan_id";
        }
        $sqlKaryawan .= " ORDER BY k.id ASC";

        $this->db->query($sqlKaryawan);
        if ($karyawan_id !== null && $karyawan_id !== '') {
            $this->db->bind(':karyawan_id', $karyawan_id);
        }
        $karyawan = $this->db->resultSet();

        $sqlAbsensi  = "SELECT karyawan_id, tanggal, status 
                        FROM absensi 
                        WHERE MONTH(tanggal) = :bulan AND YEAR(tanggal) = :tahun";
        if ($karyawan_id !== null && $karyawan_id !== '') {
            $sqlAbsensi .= " AND karyawan_id = :karyawan_id";
        }

        $this->db->query($sqlAbsensi);
        $this->db->bind(':bulan', $bulan);
        $this->db->bind(':tahun', $tahun);
        if ($karyawan_id !== null && $karyawan_id !== '') {
            $this->db->bind(':karyawan_id', $karyawan_id);
        }
        $raw_absensi = $this->db->resultSet();

        $absensi_map = [];
        foreach ($raw_absensi as $ra) {
            $absensi_map[$ra['karyawan_id']][$ra['tanggal']] = $ra['status'];
        }

        $hari_kerja     = $this->getAllHariKerja();
        $hari_libur_map = [];
        foreach ($hari_kerja as $hk) {
            $hari_libur_map[$hk['hari']] = ($hk['status'] === 'Libur');
        }

        $num_days  = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $today     = date('Y-m-d');

        $map_hari = [
            'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu',
            'Thu' => 'Kamis', 'Fri' => 'Jumat',  'Sat' => 'Sabtu', 'Sun' => 'Minggu'
        ];

        $rekap_data = [];
        $total_hari_kerja_kantor = 0;

        for ($d = 1; $d <= $num_days; $d++) {
            $tanggal_str = "$tahun-" . str_pad($bulan,2,'0',STR_PAD_LEFT) 
                                     . "-" . str_pad($d,2,'0',STR_PAD_LEFT);
            $hari_indo   = $map_hari[date('D', strtotime($tanggal_str))];
            if (!$hari_libur_map[$hari_indo]) {
                $total_hari_kerja_kantor++;
            }
        }

        foreach ($karyawan as $k) {
            $id_kar  = $k['id'];
            $hari_kerja_emp = 0;
            $hadir = $izin = $sakit = $cuti = $alfa = 0;
            $status_harian = [];

            for ($d = 1; $d <= $num_days; $d++) {
                $tanggal_str   = "$tahun-" . str_pad($bulan,2,'0',STR_PAD_LEFT) 
                                           . "-" . str_pad($d,2,'0',STR_PAD_LEFT);
                $hari_indo     = $map_hari[date('D', strtotime($tanggal_str))];
                $is_libur      = $hari_libur_map[$hari_indo];
                $absensi_status = $absensi_map[$id_kar][$tanggal_str] ?? null;

                if ($is_libur) {
                    $status_harian[$d] = 'Libur';
                } else {
                    $hari_kerja_emp++;
                    if ($tanggal_str > $today) {
                        $status_harian[$d] = 'Belum';
                    } else {
                        if ($absensi_status) {
                            if (in_array($absensi_status, ['Hadir', 'Terlambat'])) {
                                $status_harian[$d] = 'Hadir'; $hadir++;
                            } elseif ($absensi_status === 'Izin')  { $status_harian[$d] = 'Izin';  $izin++;  }
                            elseif ($absensi_status === 'Sakit')   { $status_harian[$d] = 'Sakit'; $sakit++; }
                            elseif ($absensi_status === 'Cuti')    { $status_harian[$d] = 'Cuti';  $cuti++;  }
                            else                                    { $status_harian[$d] = 'Alfa';  $alfa++;  }
                        } else {
                            $status_harian[$d] = 'Alfa'; $alfa++;
                        }
                    }
                }
            }

            $persentase = ($hari_kerja_emp > 0) 
                        ? round(($hadir / $hari_kerja_emp) * 100, 2) : 0;

            $rekap_data[] = [
                'id'           => $id_kar,
                'nik'          => $k['nik'],
                'nama'         => $k['nama'],
                'posisi'       => $k['posisi'] ?? 'Umum',
                'status_harian'=> $status_harian,
                'summary'      => [
                    'hadir'      => $hadir,
                    'izin'       => $izin,
                    'sakit'      => $sakit,
                    'cuti'       => $cuti,
                    'alfa'       => $alfa,
                    'persentase' => $persentase,
                    'hari_kerja' => $hari_kerja_emp,
                ]
            ];
        }

        return [
            'karyawan_rekap'          => $rekap_data,
            'total_hari_kerja_kantor' => $total_hari_kerja_kantor,
            'num_days'                => $num_days,
        ];
    }

    // --------------------------------------------------------------------------
    // LOG AKTIVITAS
    // --------------------------------------------------------------------------

    public function insertLog($user_id, $aktivitas) {
        try {
            $this->db->query("INSERT INTO {$this->table_log} (user_id, aktivitas, created_at) 
                              VALUES (:user_id, :aktivitas, NOW())");
            $this->db->bind(':user_id',   $user_id);
            $this->db->bind(':aktivitas', $aktivitas);
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}