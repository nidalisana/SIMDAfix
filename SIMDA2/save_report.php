<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $schoolName = $_POST['school_name'];
    $totalStudents = $_POST['total_students'];
    $status = $_POST['status'];
    $classData = json_decode($_POST['class_data'], true);

    // Simpan ke session (bisa diganti dengan database)
    if (!isset($_SESSION['laporan'])) {
        $_SESSION['laporan'] = [];
    }

    $_SESSION['laporan'][] = [
        "sekolah" => $schoolName,
        "total_siswa" => $totalStudents,
        "status" => $status,
        "kelas" => $classData
    ];

    // Redirect ke halaman laporan
    header("Location: laporan.php");
    exit();
}
?>
