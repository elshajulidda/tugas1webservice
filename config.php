<?php
// Konfigurasi Database
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'tiketkonser_simple';

// Buat koneksi
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Fungsi sederhana
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function tanggal($tanggal) {
    $bulan = array(
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    $split = explode('-', $tanggal);
    return $split[2] . ' ' . $bulan[(int)$split[1]-1] . ' ' . $split[0];
}
?>