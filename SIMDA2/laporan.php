<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $index = $_POST['delete'];
        if (isset($_SESSION['laporan'][$index])) {
            unset($_SESSION['laporan'][$index]);
            $_SESSION['laporan'] = array_values($_SESSION['laporan']);
        }
    } else {
        $schoolName = $_POST['school_name'];
        $kepsek = $_POST['kepsek'];
        $totalStudents = $_POST['total_students'];
        $status = $_POST['status'];
        
        // Ambil data kelas dari form
        $classData = isset($_POST['class_data']) ? json_decode($_POST['class_data'], true) : [];
        
        // Simpan ke session
        $_SESSION['laporan'][] = [
            'sekolah' => $schoolName,
            'kepsek' => $kepsek,
            'total_siswa' => $totalStudents,
            'status' => $status,
            'class_data' => $classData
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="laporan">
    <?php include 'sidebar.php'; ?>
    <button class="toggle-btn" id="toggleSidebar"><i class="bi bi-list"></i></button>
    <div class="content" id="content">
        <div class="header">
            <img src="assets/logo_dinas.png" alt="Logo">
        </div>

        <h2 class="page-title">Laporan</h2>

        <div class="d-flex justify-content-between my-3">
            <input type="text" id="searchInput" class="form-control w-25" placeholder="Search">
        </div>

        <table class="table table-bordered">
            <thead>
                <tr class="text-center" style="background-color: #FFC107; color: black;">
                    <th class="text-center">Nama Sekolah</th>
                    <th class="text-center">Jumlah Siswa</th>
                    <th class="text-center">Keterangan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="reportTable">
                <?php if (!empty($_SESSION['laporan'])): ?>
                    <?php foreach ($_SESSION['laporan'] as $index => $data): ?>
                        <tr>
                            <td><?php echo $data['sekolah']; ?></td>
                            <td class="text-center"><?php echo $data['total_siswa']; ?></td>
                            <td class="text-center"><?php echo $data['status']; ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <!-- Download PDF -->
                                    <!-- Download PDF -->
                                    <form action="download_pdf.php" method="post">
                                        <input type="hidden" name="school_name" value="<?php echo $data['sekolah']; ?>">
                                        <input type="hidden" name="kepsek" value="<?php echo $data['kepsek']; ?>">
                                        <input type="hidden" name="total_students" value="<?php echo $data['total_siswa']; ?>">
                                        <input type="hidden" name="status" value="<?php echo $data['status']; ?>">
                                        <input type="hidden" name="class_data" value='<?php echo json_encode($data['class_data']); ?>'>
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-file-earmark-pdf"></i> PDF
                                        </button>
                                    </form>
                                    
                                    <!-- Hapus -->
                                    <form method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                        <input type="hidden" name="delete" value="<?php echo $index; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            $('#searchInput').on('keyup', function() {
                let value = $(this).val().toLowerCase();
                $('#reportTable tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>
</body>
</html>
