<?php
// ==============================================================================
// PENGAJUAN MODEL (SIAKAR) - DUAL MAPPING (ADMIN & KARYAWAN)
// Mengelola data pengajuan dispensasi (Izin, Sakit, Cuti) secara terpusat
// ==============================================================================

class PengajuanModel {
    private $db;
    private $table = 'izin_cuti';

    public function __construct() {
        $this->db = new Database();
    }

    // ==============================================================================
    // UNTUK AKSES ADMIN: Memuat Seluruh Pengajuan dari Semua Karyawan
    // ==============================================================================
    public function getAllPengajuan() {
        $this->db->query("SELECT ic.*, k.nama, k.nik, j.nama_jabatan AS posisi 
                          FROM " . $this->table . " ic
                          JOIN karyawan k ON ic.karyawan_id = k.id
                          LEFT JOIN jabatan j ON k.jabatan_id = j.id
                          ORDER BY ic.created_at DESC");
        return $this->db->resultSet();
    }

    // Mengambil satu data pengajuan spesifik berdasarkan ID
    public function getPengajuanById($id) {
        $this->db->query("SELECT ic.*, k.nama, k.nik, k.email 
                          FROM " . $this->table . " ic
                          JOIN karyawan k ON ic.karyawan_id = k.id
                          WHERE ic.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Memperbarui status persetujuan pengajuan (Oleh Admin)
    public function updateStatus($id, $status) {
        $this->db->query("UPDATE " . $this->table . " SET status = :status WHERE id = :id");
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Memasukkan log absensi otomatis apabila dispensasi disetujui
    public function insertAbsensiDispensasi($karyawan_id, $tanggal, $status) {
        try {
            // Periksa apakah absensi pada hari tersebut sudah ada
            $this->db->query("SELECT id FROM absensi WHERE karyawan_id = :karyawan_id AND tanggal = :tanggal");
            $this->db->bind(':karyawan_id', $karyawan_id);
            $this->db->bind(':tanggal', $tanggal);
            $exist = $this->db->single();

            if ($exist) {
                // Update jika sudah terlanjur absen harian
                $this->db->query("UPDATE absensi SET status = :status, jam_masuk = NULL, jam_pulang = NULL WHERE id = :id");
                $this->db->bind(':status', $status);
                $this->db->bind(':id', $exist['id']);
            } else {
                // Insert data baru
                $this->db->query("INSERT INTO absensi (karyawan_id, tanggal, status) VALUES (:karyawan_id, :tanggal, :status)");
                $this->db->bind(':karyawan_id', $karyawan_id);
                $this->db->bind(':tanggal', $tanggal);
                $this->db->bind(':status', $status);
            }
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }

    // ==============================================================================
    // UNTUK AKSES KARYAWAN (MANDIRI): Saring & Tulis Pengajuan Baru
    // ==============================================================================

    // Mengambil seluruh riwayat pengajuan milik Karyawan yang sedang login
    public function getPengajuanByKaryawan($karyawan_id) {
        $this->db->query("SELECT * FROM " . $this->table . " 
                          WHERE karyawan_id = :karyawan_id 
                          ORDER BY created_at DESC");
        $this->db->bind(':karyawan_id', $karyawan_id);
        return $this->db->resultSet();
    }

    // Menyimpan entri pengajuan dispensasi mandiri baru
    public function insertPengajuan($data) {
        try {
            $this->db->query("INSERT INTO " . $this->table . " 
                              (karyawan_id, jenis, tanggal_mulai, tanggal_selesai, alasan, bukti, status, created_at) 
                              VALUES (:karyawan_id, :jenis, :tanggal_mulai, :tanggal_selesai, :alasan, :bukti, 'Pending', NOW())");
            
            $this->db->bind(':karyawan_id', $data['karyawan_id']);
            $this->db->bind(':jenis', $data['jenis']);
            $this->db->bind(':tanggal_mulai', $data['tanggal_mulai']);
            $this->db->bind(':tanggal_selesai', $data['tanggal_selesai']);
            $this->db->bind(':alasan', $data['alasan']);
            $this->db->bind(':bukti', $data['bukti']);
            
            return $this->db->execute();
        } catch (Exception $e) {
            return false;
        }
    }
}