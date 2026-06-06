<?php
require_once __DIR__ . '/app.php';

// Ensure all date() / strtotime() formatting follows WIB.
// Important on hosting where PHP default timezone is often UTC.
date_default_timezone_set('Asia/Jakarta');

function otorisasi($peran_yang_diizinkan)
{
    // Pastikan session sudah dimulai. Jika belum, mulai.
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Cek apakah pengguna sudah login dan memiliki peran yang diizinkan
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $peran_yang_diizinkan)) {
        // Jika tidak, redirect ke landingpage.php
        header('Location: ' . app_url('landingpage.php'));
        exit(); // Penting untuk menghentikan eksekusi skrip lebih lanjut
    }
}
