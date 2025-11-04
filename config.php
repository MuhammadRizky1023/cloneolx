<?php
// Konfigurasi koneksi ke database MySQL
$host = "localhost";     // Server database (biasanya localhost)
$user = "root";          // Username default XAMPP
$pass = "";              // Password default (kosong di XAMPP)
$db   = "olx";           // Nama database kamu

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Mengecek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
} else {
    echo "Koneksi ke database OLX berhasil!";
}
?>
