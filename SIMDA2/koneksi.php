<?php
$host = "localhost"; // Server database (default: localhost)
$user = "root"; // Username phpMyAdmin (default: root di XAMPP)
$password = ""; // Password (kosongkan jika pakai XAMPP)
$database = "sekolah_db"; // Nama database yang sudah dibuat

// Membuat koneksi
$conn = new mysqli($host, $user, $password, $database);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
