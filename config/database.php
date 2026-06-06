<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_kas_kelas';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Ensure consistent encoding + timezone across environments (WIB)
@mysqli_set_charset($conn, 'utf8mb4');
@mysqli_query($conn, "SET time_zone = '+07:00'");
