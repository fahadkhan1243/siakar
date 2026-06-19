<?php
// ==============================================================================
// FRONT CONTROLLER (Gerbang Utama Aplikasi)
// Memuat semua komponen core, konfigurasi, dan menjalankan routing engine
// ==============================================================================

// Memuat file konfigurasi global
require_once '../app/config/config.php';

// Memuat semua core library penunjang MVC secara prosedural
require_once '../app/core/App.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Database.php';
require_once '../app/core/Helper.php';

// Inisialisasi Aplikasi SIAKAR
$app = new App();