<?php
// ==============================================================================
// USER MODEL
// Menangani proses logika data akun login admin dan karyawan
// ==============================================================================

class UserModel {
    private $table = 'users';
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Mengambil data user berdasarkan username beserta data profil karyawannya
    public function getUserByUsername($username) {
        $sql = "SELECT u.*, k.nama, k.foto, k.status as status_karyawan 
                FROM " . $this->table . " u 
                LEFT JOIN karyawan k ON u.karyawan_id = k.id 
                WHERE u.username = :username";
        
        $this->db->query($sql);
        $this->db->bind(':username', $username);
        return $this->db->single();
    }
}