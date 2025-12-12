<?php
require('fpdf.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schoolName = $_POST['school_name'];
    $kepsek = $_POST['kepsek'] ?? 'Tidak Diketahui';
    $totalStudents = $_POST['total_students'];
    $status = $_POST['status'];
    $classData = isset($_POST['class_data']) ? json_decode($_POST['class_data'], true) : [];

    // Mengelompokkan kelas berdasarkan tingkat (1-6)
    $tingkat = [
        1 => ['total' => 0, 'kelas' => []],
        2 => ['total' => 0, 'kelas' => []],
        3 => ['total' => 0, 'kelas' => []],
        4 => ['total' => 0, 'kelas' => []],
        5 => ['total' => 0, 'kelas' => []],
        6 => ['total' => 0, 'kelas' => []]
    ];

    // Proses data kelas
    foreach ($classData as $class) {
        $kelasInfo = $class['kelas'];
        $level = intval($kelasInfo[0]); // Mengambil angka pertama dari kelas (1A -> 1, 2B -> 2, dll)
        
        if (isset($tingkat[$level])) {
            $tingkat[$level]['total'] += $class['siswa'];
            $tingkat[$level]['kelas'][] = $class;
        }
    }

    // Buat PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    
    // Header
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(190, 10, "Laporan Kuota Sekolah", 0, 1, 'C');
    $pdf->Ln(5);

    // Informasi Sekolah
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(50, 8, "Nama Sekolah:", 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(140, 8, $schoolName, 0, 1);

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(50, 8, "Kepala Sekolah:", 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(140, 8, $kepsek, 0, 1);

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(50, 8, "Total Siswa:", 0, 0);
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(140, 8, $totalStudents, 0, 1);
    $pdf->Ln(5);

    // Tabel Ringkasan per Tingkat
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(190, 10, "Data Siswa Per Tingkat", 0, 1, 'C');
    
    // Header tabel
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(200, 220, 255);
    $pdf->Cell(25, 8, "Tingkat", 1, 0, 'C', true);
    $pdf->Cell(25, 8, "Jumlah Siswa", 1, 0, 'C', true);
    $pdf->Cell(25, 8, "Kapasitas", 1, 0, 'C', true);
    $pdf->Cell(25, 8, "Status", 1, 1, 'C', true);

    // Isi tabel per tingkat
    $pdf->SetFont('Arial', '', 10);
    $totalKeseluruhan = 0;
    foreach ($tingkat as $level => $data) {
        $totalSiswa = $data['total'];
        $totalKeseluruhan += $totalSiswa;
        
        // Tentukan status berdasarkan jumlah siswa per tingkat (84 siswa = full)
        $statusTingkat = "Available";
        if ($totalSiswa == 84) {
            $statusTingkat = "Full";
        } elseif ($totalSiswa > 84) {
            $statusTingkat = "Over";
        }
        
        $pdf->Cell(25, 8, "Kelas " . $level, 1, 0, 'C');
        $pdf->Cell(25, 8, $totalSiswa, 1, 0, 'C');
        $pdf->Cell(25, 8, "84", 1, 0, 'C');
        $pdf->Cell(25, 8, $statusTingkat, 1, 1, 'C');
    }

    // Total Keseluruhan
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(25, 8, "Total", 1, 0, 'C', true);
    $pdf->Cell(25, 8, $totalKeseluruhan, 1, 0, 'C', true);
    $pdf->Cell(25, 8, "504", 1, 0, 'C', true);
    $pdf->Cell(25, 8, $status, 1, 1, 'C', true);

    $pdf->Ln(5);

    // Detail per Kelas
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(190, 10, "Detail Per Kelas", 0, 1, 'C');
    
    // Header tabel detail
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(20, 8, "Kelas", 1, 0, 'C', true);
    $pdf->Cell(60, 8, "Wali Kelas", 1, 0, 'C', true);
    $pdf->Cell(40, 8, "No. Handphone", 1, 0, 'C', true);
    $pdf->Cell(30, 8, "Jumlah Siswa", 1, 0, 'C', true);
    $pdf->Cell(40, 8, "Status", 1, 1, 'C', true);

    // Isi tabel detail kelas
    $pdf->SetFont('Arial', '', 10);
    foreach ($classData as $class) {
        $statusKelas = "Available";
        if ($class['siswa'] == 28) {
            $statusKelas = "Full";
        } elseif ($class['siswa'] > 28) {
            $statusKelas = "Over";
        }
        
        $pdf->Cell(20, 8, $class['kelas'], 1, 0, 'C');
        $pdf->Cell(60, 8, $class['wali'], 1, 0, 'L');
        $pdf->Cell(40, 8, $class['hp'], 1, 0, 'C');
        $pdf->Cell(30, 8, $class['siswa'], 1, 0, 'C');
        $pdf->Cell(40, 8, $statusKelas, 1, 1, 'C');
    }

    // Output PDF
    $pdf->Output('D', 'Laporan_' . str_replace(' ', '_', $schoolName) . '.pdf');
}
?>