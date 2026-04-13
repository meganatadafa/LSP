<?php
// Konfigurasi Database
$host = 'localhost';
$username = 'root';
$password = 'root';
$dbname = '27_Muhammad_Meganata_Dafa_Wardana';

// Membuat koneksi
$conn = mysqli_connect($host, $username, $password, $dbname);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');
