<?php
include 'koneksi.php';

$result = $conn->query("SELECT * FROM sekolah");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <button class="toggle-btn" id="toggleSidebar"><i class="bi bi-list"></i></button>
    <!-- Main Content -->
    <div class="content" id="content">
        <div class="header">
        <div class="logo-container">
            <img src="assets/logo_dinas.png" alt="Logo">
        </div>
        <h2>Daftar Sekolah</h2>
    </div>
        <div class="search-container">
            <input type="text" id="searchInput" class="form-control" placeholder="Masukkan nama sekolah">
            <div class="school-list list-group" id="schoolList">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <a href="detail_sekolah.php?school=<?php echo urlencode($row['nama_sekolah']); ?>" 
                       class="list-group-item list-group-item-action">
                        <?php echo $row['nama_sekolah']; ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
    $(document).ready(function () {
        $("#searchInput").on("keyup", function () {
            var value = $(this).val().toLowerCase(); // Ambil input dan ubah menjadi huruf kecil
            $("#schoolHeadTable tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1); 
            });x
        });
    });
</script>
</body>
</html>
