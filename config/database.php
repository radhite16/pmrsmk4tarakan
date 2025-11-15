<?php
// ========================================
// Konfigurasi Database PMR
// ========================================

// Informasi koneksi database
$host = 'localhost';        // Host database (biasanya localhost)
$username = 'root';         // Username database
$password = '';             // Password database (kosong untuk default XAMPP)
$database = 'db_pmr';       // Nama database

// Membuat koneksi ke database
$conn = mysqli_connect($host, $username, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset ke UTF-8 untuk mendukung karakter Indonesia
mysqli_set_charset($conn, "utf8");

// (Opsional) Tampilkan pesan sukses - hapus di production
// echo "Koneksi database berhasil!";
?>