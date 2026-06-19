<?php
// ==============================================================================
// KARYAWAN MODEL (SIAKAR) - ADVANCED PROFILE & CREDENTIALS PATTERN
// Menangani manipulasi database karyawan terintegrasi dengan tabel users
// ==============================================================================

class KaryawanModel {
    private $db;
    private $table_karyawan = 'karyawan';
    private $table_users = 'users';

    public function __construct() {
        $this->db = new Database();
    }

    // ==============================================================================
    // UTILITY: Mengambil Semua Data Karyawan beserta Informasi Akun Login (Username)
    // ==============================================================================
    public function getAllKaryawan() {
        $this->db->query("SELECT k.*, j.nama_jabatan, u.username, u.id AS user_id 
                          FROM " . $this->table_karyawan . " k 
                          LEFT JOIN jabatan j ON k.jabatan_id = j.id 
                          LEFT JOIN " . $this->table_users . " u ON u.karyawan_id = k.id
                          ORDER BY k.id DESC");
        return $this->db->resultSet();
    }

    // Mengambil profil rinci karyawan tunggal berdasarkan ID
    public function getKaryawanById($id) {
        $this->db->query("SELECT k.*, j.nama_jabatan, u.username 
                          FROM " . $this->table_karyawan . " k 
                          LEFT JOIN jabatan j ON k.jabatan_id = j.id 
                          LEFT JOIN " . $this->table_users . " u ON u.karyawan_id = k.id 
                          WHERE k.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // ==============================================================================
    // VALIDASI: Pemeriksaan Duplikasi NIK dan Username
    // ==============================================================================
    public function checkNikExists($nik, $exclude_id = null) {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table_karyawan . " WHERE nik = :nik";
        if ($exclude_id !== null) {
            $sql .= " AND id != :exclude_id";
        }
        $this->db->query($sql);
        $this->db->bind(':nik', $nik);
        if ($exclude_id !== null) {
            $this->db->bind(':exclude_id', $exclude_id);
        }
        return $this->db->single()['total'] > 0;
    }

    public function checkUsernameExists($username, $exclude_karyawan_id = null) {
        $sql = "SELECT COUNT(*) as total FROM " . $this->table_users . " WHERE username = :username";
        if ($exclude_karyawan_id !== null) {
            $sql .= " AND karyawan_id != :exclude_karyawan_id";
        }
        $this->db->query($sql);
        $this->db->bind(':username', $username);
        if ($exclude_karyawan_id !== null) {
            $this->db->bind(':exclude_karyawan_id', $exclude_karyawan_id);
        }
        return $this->db->single()['total'] > 0;
    }

    // ==============================================================================
    // WRITE: Operasi CRUD & Kredensial Login
    // ==============================================================================
    public function insertKaryawan($data) {
        try {
            // Mulai transaksi database jika didukung sistem piringan InnoDB
            $this->db->query("INSERT INTO " . $this->table_karyawan . " 
                              (nik, nama, email, telepon, jabatan_id, status, foto) 
                              VALUES (:nik, :nama, :email, :telepon, :jabatan_id, 'Aktif', 'default.png')");
            
            $this->db->bind(':nik', $data['nik']);
            $this->db->bind(':nama', $data['nama']);
            $this->db->bind(':email', $data['email']);
            $this->db->bind(':telepon', $data['telepon']);
            $this->db->bind(':jabatan_id', $data['jabatan_id']);
            $this->db->execute();

            // Ambil ID karyawan yang baru saja terinput
            $this->db->query("SELECT id FROM " . $this->table_karyawan . " WHERE nik = :nik LIMIT 1");
            $this->db->bind(':nik', $data['nik']);
            $karyawan_id = $this->db->single()['id'];

            // Daftarkan Akun Login Default Karyawan (Username = NIK, Password default = NIK hashed)
            $password_hashed = password_hash($data['nik'], PASSWORD_DEFAULT);
            $this->db->query("INSERT INTO " . $this->table_users . " 
                              (username, password, role, karyawan_id) 
                              VALUES (:username, :password, 'Karyawan', :karyawan_id)");
            
            $this->db->bind(':username', $data['nik']);
            $this->db->bind(':password', $password_hashed);
            $this->db->bind(':karyawan_id', $karyawan_id);
            
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateKaryawan($data) {
        try {
            // Update tabel karyawan dasar
            $this->db->query("UPDATE " . $this->table_karyawan . " 
                              SET nik = :nik, nama = :nama, email = :email, telepon = :telepon, 
                                  jabatan_id = :jabatan_id, status = :status 
                              WHERE id = :id");
            
            $this->db->bind(':nik', $data['nik']);
            $this->db->bind(':nama', $data['nama']);
            $this->db->bind(':email', $data['email']);
            $this->db->bind(':telepon', $data['telepon']);
            $this->db->bind(':jabatan_id', $data['jabatan_id']);
            $this->db->bind(':status', $data['status']);
            $this->db->bind(':id', $data['id']);
            $this->db->execute();

            // Cascade update username di tabel users apabila NIK karyawan disunting
            $this->db->query("UPDATE " . $this->table_users . " 
                              SET username = :nik 
                              WHERE karyawan_id = :karyawan_id AND username = (SELECT nik FROM " . $this->table_karyawan . " WHERE id = :karyawan_id)");
            $this->db->bind(':nik', $data['nik']);
            $this->db->bind(':karyawan_id', $data['id']);
            
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    // UPDATE KREDENSIAL AKUN LOGIN SECARA KHUSUS (DIPANGGIL CONTROLLER ADMIN)
    public function updateKredensial($karyawan_id, $username, $password = null) {
        try {
            if (!empty($password)) {
                // Skenario A: Perbarui Username dan Kata Sandi Sekaligus
                $password_hashed = password_hash($password, PASSWORD_DEFAULT);
                $this->db->query("UPDATE " . $this->table_users . " 
                                  SET username = :username, password = :password 
                                  WHERE karyawan_id = :karyawan_id");
                $this->db->bind(':password', $password_hashed);
            } else {
                // Skenario B: Hanya Perbarui Username saja
                $this->db->query("UPDATE " . $this->table_users . " 
                                  SET username = :username 
                                  WHERE karyawan_id = :karyawan_id");
            }
            $this->db->bind(':username', $username);
            $this->db->bind(':karyawan_id', $karyawan_id);
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    public function updateFoto($karyawan_id, $foto_name) {
        $this->db->query("UPDATE " . $this->table_karyawan . " SET foto = :foto WHERE id = :id");
        $this->db->bind(':foto', $foto_name);
        $this->db->bind(':id', $karyawan_id);
        return $this->db->execute();
    }

    public function deleteKaryawan($id) {
        try {
            // Hapus log aktivitas dan absensi terlebih dahulu (Clean delete cascade)
            $this->db->query("DELETE FROM " . $this->table_users . " WHERE karyawan_id = :id");
            $this->db->bind(':id', $id);
            $this->db->execute();

            $this->db->query("DELETE FROM absensi WHERE karyawan_id = :id");
            $this->db->bind(':id', $id);
            $this->db->execute();

            $this->db->query("DELETE FROM " . $this->table_karyawan . " WHERE id = :id");
            $this->db->bind(':id', $id);
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}