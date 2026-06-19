<?php
// ==============================================================================
// PASSWORD RESET & ALIGNMENT UTILITY
// Menggunakan engine PHP lokal untuk generate hash bcrypt yang 100% kompatibel.
// ==============================================================================

// Panggil konfigurasi dan database wrapper
require_once '../app/config/config.php';
require_once '../app/core/Database.php';

$db = new Database();

// Password mentah (Plain Text)
$pass_admin_raw = 'admin123';
$pass_karyawan_raw = 'karyawan123';

// Generate hash secara realtime menggunakan engine lokal Anda
$hash_admin = password_hash($pass_admin_raw, PASSWORD_BCRYPT);
$hash_karyawan = password_hash($pass_karyawan_raw, PASSWORD_BCRYPT);

try {
    // 1. Update Password untuk User: admin
    $db->query("UPDATE users SET password = :password WHERE username = 'admin'");
    $db->bind(':password', $hash_admin);
    $db->execute();

    // 2. Update Password untuk User: budi
    $db->query("UPDATE users SET password = :password WHERE username = 'budi'");
    $db->bind(':password', $hash_karyawan);
    $db->execute();

    // 3. Update Password untuk User: citra
    $db->query("UPDATE users SET password = :password WHERE username = 'citra'");
    $db->bind(':password', $hash_karyawan);
    $db->execute();

    // Tampilan sukses yang rapi
    echo "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 30px; border: 1px solid #10b981; background-color: #f0fdf4; border-radius: 8px;'>
        <h2 style='color: #15803d; margin-top: 0;'>🎉 Reset Password Berhasil!</h2>
        <p style='color: #1e293b;'>Engine PHP Anda telah menghasilkan hash baru dan memperbarui database secara sukses.</p>
        <hr style='border: 0; border-top: 1px solid #bbf7d0; margin: 20px 0;'>
        <p><strong>Silakan login kembali dengan kredensial berikut:</strong></p>
        <table style='width: 100%; border-collapse: collapse;'>
            <tr style='background-color: #dcfce7;'>
                <th style='padding: 10px; border: 1px solid #bbf7d0; text-align: left;'>Username</th>
                <th style='padding: 10px; border: 1px solid #bbf7d0; text-align: left;'>Password</th>
                <th style='padding: 10px; border: 1px solid #bbf7d0; text-align: left;'>Role</th>
            </tr>
            <tr>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'>admin</td>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'><code>admin123</code></td>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'>Admin</td>
            </tr>
            <tr>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'>budi</td>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'><code>karyawan123</code></td>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'>Karyawan</td>
            </tr>
            <tr>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'>citra</td>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'><code>karyawan123</code></td>
                <td style='padding: 10px; border: 1px solid #bbf7d0;'>Karyawan</td>
            </tr>
        </table>
        <p style='color: #b91c1c; font-weight: bold; margin-top: 25px; font-size: 0.9rem;'>
            ⚠️ CATATAN KEAMANAN: Setelah berhasil masuk, silakan hapus file 'public/reset_password.php' ini agar tidak disalahgunakan orang lain!
        </p>
    </div>
    ";
} catch (Exception $e) {
    echo "
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 30px; border: 1px solid #ef4444; background-color: #fef2f2; border-radius: 8px;'>
        <h2 style='color: #991b1b; margin-top: 0;'>❌ Gagal Mereset Password</h2>
        <p style='color: #1e293b;'>" . $e->getMessage() . "</p>
    </div>
    ";
}