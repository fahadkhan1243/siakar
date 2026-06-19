<?php
// ==============================================================================
// AUTH CONTROLLER
// Mengontrol proses masuk (Login) dan keluar (Logout) sistem multi-role
// ==============================================================================

class Auth extends Controller {
    
    public function login() {
        Helper::startSession();

        // Jika user sudah memiliki session login aktif, arahkan langsung ke dashboard yang sesuai
        if(isset($_SESSION['user_id'])) {
            if($_SESSION['role'] === 'Admin') {
                Helper::redirect('admin/dashboard');
            } else {
                Helper::redirect('karyawan/dashboard');
            }
        }

        $data = [
            'title' => 'Login | SIAKAR',
            'error' => ''
        ];

        // Jika form login dikirim menggunakan metode POST
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = Helper::sanitize($_POST['username']);
            $password = $_POST['password'];

            if(empty($username) || empty($password)) {
                $data['error'] = 'Username dan password wajib diisi!';
            } else {
                $userModel = $this->model('UserModel');
                $user = $userModel->getUserByUsername($username);

                // Validasi data user
                if($user) {
                    // Jika login sebagai karyawan, pastikan status karyawannya aktif
                    if($user['role'] === 'Karyawan' && $user['status_karyawan'] !== 'Aktif') {
                        $data['error'] = 'Akun Anda tidak aktif. Silakan hubungi Administrator!';
                    } else {
                        // Verifikasi password hash menggunakan standard PHP
                        if(password_verify($password, $user['password'])) {
                            
                            // Registrasi data session secara aman
                            $_SESSION['user_id']     = $user['id'];
                            $_SESSION['username']   = $user['username'];
                            $_SESSION['role']       = $user['role'];
                            $_SESSION['karyawan_id'] = $user['karyawan_id'];
                            $_SESSION['nama']       = $user['nama'] ?? 'System Administrator';
                            $_SESSION['foto']       = $user['foto'] ?? 'default.png';

                            // Redirect berdasarkan role akses
                            if($user['role'] === 'Admin') {
                                Helper::redirect('admin/dashboard');
                            } else {
                                Helper::redirect('karyawan/dashboard');
                            }
                        } else {
                            $data['error'] = 'Password yang Anda masukkan salah!';
                        }
                    }
                } else {
                    $data['error'] = 'Username tidak terdaftar di sistem!';
                }
            }
        }

        // Tampilkan halaman view login
        $this->view('auth/login', $data);
    }

    // Proses Log Out
    public function logout() {
        Helper::startSession();
        
        // Hapus semua data sesi
        $_SESSION = [];
        session_unset();
        session_destroy();
        
        Helper::redirect('auth/login');
    }
}