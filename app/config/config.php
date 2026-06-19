<?php
// ==============================================================================
// CONFIGURATION FILE
// Mengatur URL dasar sistem dan kredensial koneksi database MySQL
// ==============================================================================

// Set timezone agar seluruh fungsi date()/time() mengikuti WIB
date_default_timezone_set('Asia/Jakarta');

// Base URL (Sesuaikan dengan nama folder proyek Anda di htdocs)
define('BASEURL', 'http://localhost/siakar/public');

// Kredensial Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'siakar_db');