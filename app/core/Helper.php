<?php
// ==============================================================================
// HELPER UTILITY CLASS
// Kumpulan fungsi pembantu untuk keamanan sesi, sanitasi, dan pengalihan URL
// ==============================================================================

class Helper {
    // Sanitasi input form dari potensi serangan XSS (Cross-Site Scripting)
    public static function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    // Memulai session secara aman jika belum dimulai
    public static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Fungsi redirect (pengalihan halaman) instan
    public static function redirect($url) {
        header('Location: ' . BASEURL . '/' . $url);
        exit;
    }
}