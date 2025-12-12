<?php
session_start();

// Data akun contoh (dalam aplikasi nyata, gunakan database)
$valid_username = "admin";
$valid_password = "12345";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    if ($username == $valid_username && $password == $valid_password) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php"); // Redirect ke dashboard
        exit;
    } else {
        echo "<script>alert('Username atau Password salah!'); window.location.href='index.php';</script>";
    }
}
?>
