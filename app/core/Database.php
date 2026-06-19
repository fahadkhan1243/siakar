<?php
// ==============================================================================
// DATABASE WRAPPER (PDO - PHP Data Objects)
// Menggunakan Prepared Statement untuk proteksi mutlak terhadap SQL Injection
// ==============================================================================

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;

    private $dbh; // Database Handler
    private $stmt; // Statement

    public function __construct() {
        // Set DSN (Data Source Name)
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname . ';charset=utf8mb4';
        
        $option = [
            PDO::ATTR_PERSISTENT => true, // Menjaga koneksi tetap aktif untuk performa lebih baik
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Menangkap error sebagai Exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Default output sebagai array asosiatif
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $option);
        } catch(PDOException $e) {
            die("Koneksi Database Gagal: " . $e->getMessage());
        }
    }

    // Fungsi untuk mempersiapkan query SQL
    public function query($sql) {
        $this->stmt = $this->dbh->prepare($sql);
    }

    // Fungsi binding parameter untuk menghindari manipulasi query (SQL Injection)
    public function bind($param, $value, $type = null) {
        if(is_null($type)) {
            switch(true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    // Eksekusi query
    public function execute() {
        return $this->stmt->execute();
    }

    // Mengambil banyak baris data (Hasil berupa array dari array asosiatif)
    public function resultSet() {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    // Mengambil satu baris data saja (Sangat cocok untuk data detail / login)
    public function single() {
        $this->execute();
        return $this->stmt->fetch();
    }

    // Menghitung jumlah baris terdampak
    public function rowCount() {
        return $this->stmt->rowCount();
    }
}