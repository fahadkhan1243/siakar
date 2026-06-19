<?php
// ==============================================================================
// JABATAN MODEL (SIAKAR) - DYNAMIC COLUMN DETECTION
// Mendeteksi otomatis kolom database untuk mencegah kegagalan tambah/edit jabatan
// ==============================================================================

class JabatanModel {
    private $table = 'jabatan';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Mengambil seluruh data jabatan struktural
    public function getAllJabatan() {
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Mengambil satu data jabatan berdasarkan ID
    public function getJabatanById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Fungsi pembantu untuk mendeteksi apakah kolom 'gaji_pokok' masih ada di database
    private function hasGajiPokokColumn() {
        try {
            $this->db->query("SHOW COLUMNS FROM " . $this->table . " LIKE 'gaji_pokok'");
            $result = $this->db->resultSet();
            return !empty($result);
        } catch (Exception $e) {
            return false;
        }
    }

    // Menyimpan entri jabatan baru dengan deteksi kolom dinamis
    public function insertJabatan($nama_jabatan) {
        if ($this->hasGajiPokokColumn()) {
            // Jika kolom gaji_pokok masih ada di MySQL, isi dengan default 0 agar tidak error Constraint
            $this->db->query("INSERT INTO " . $this->table . " (nama_jabatan, gaji_pokok) VALUES (:nama_jabatan, 0)");
        } else {
            // Jika kolom gaji_pokok sudah dihapus dari MySQL, hanya simpan nama_jabatan
            $this->db->query("INSERT INTO " . $this->table . " (nama_jabatan) VALUES (:nama_jabatan)");
        }
        $this->db->bind(':nama_jabatan', $nama_jabatan);
        return $this->db->execute();
    }

    // Memperbarui informasi nama jabatan dengan deteksi kolom dinamis
    public function updateJabatan($id, $nama_jabatan) {
        $this->db->query("UPDATE " . $this->table . " SET nama_jabatan = :nama_jabatan WHERE id = :id");
        $this->db->bind(':nama_jabatan', $nama_jabatan);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Menghapus data jabatan
    public function deleteJabatan($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}