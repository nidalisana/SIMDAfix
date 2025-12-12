<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php'; // Memanggil koneksi database

// Pastikan koneksi database sudah tersedia
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Tambah Data Kepala Sekolah
if (isset($_POST['tambah'])) {
    $nama_sekolah = $_POST['nama_sekolah'];
    $nama_kepsek = $_POST['nama_kepsek'];
    $no_hp = $_POST['no_hp'];

    $query = "INSERT INTO kepala_sekolah (nama_sekolah, nama_kepsek, no_hp) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $nama_sekolah, $nama_kepsek, $no_hp);
    
    if ($stmt->execute()) {
        header("Location: data_kepala_sekolah.php");
        exit();
    } else {
        error_log("Error: " . $stmt->error);
        echo "Terjadi kesalahan!";
    }
}

// Edit Data Kepala Sekolah
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $nama_sekolah = $_POST['nama_sekolah'];
    $nama_kepsek = $_POST['nama_kepsek'];
    $no_hp = $_POST['no_hp'];

    $query = "UPDATE kepala_sekolah SET nama_sekolah=?, nama_kepsek=?, no_hp=? WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssi", $nama_sekolah, $nama_kepsek, $no_hp, $id);
    
    if ($stmt->execute()) {
        header("Location: data_kepala_sekolah.php");
        exit();
    } else {
        error_log("Error: " . $stmt->error);
        echo "Terjadi kesalahan!";
    }
}

// Hapus Data Kepala Sekolah
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM kepala_sekolah WHERE id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: data_kepala_sekolah.php");
        exit();
    } else {
        error_log("Error: " . $stmt->error);
        echo "Terjadi kesalahan!";
    }
}

// Ambil data kepala sekolah dari database
$result = $conn->query("SELECT * FROM kepala_sekolah");
?>

<!DOCTYPE html> 
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kepala Sekolah</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">

    <!-- jQuery (dimuat sebelum Bootstrap JS) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
</head>
<body class="kepsek-page">

<?php include 'sidebar.php'; ?>
<!-- Toggle Button -->
<button class="toggle-btn" id="toggleSidebar"><i class="bi bi-list"></i></button>

<!-- Konten Utama -->
<div class="content" id="content">
    <div class="header">
        <img src="assets/logo_dinas.png" alt="Logo">
        </div>
        <h2 class="page-title">Daftar Data Kepala Sekolah</h2>
        <div class="d-flex justify-content-between my-3">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-circle"></i> Tambah Data
            </button>
            <input type="text" id="searchInput" class="form-control w-25" placeholder="Search">
        </div>
        <table class="table table-bordered">
            <thead>
                <tr class="text-center" style="background-color: #FFC107; color: black;">
                    <th>Sekolah</th>
                    <th>Nama</th>
                    <th>No. Handphone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="schoolHeadTable">
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['nama_sekolah']; ?></td>
                    <td><?php echo $row['nama_kepsek']; ?></td>
                    <td><?php echo isset($row['no_hp']) ? $row['no_hp'] : '-'; ?></td>
                    <td class="text-center">
                        <button class="btn btn-warning btn-sm edit-btn" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modalEdit"
                            data-id="<?php echo $row['id']; ?>"
                            data-nama_sekolah="<?php echo $row['nama_sekolah']; ?>"
                            data-nama_kepsek="<?php echo $row['nama_kepsek']; ?>"
                            data-no_hp="<?php echo $row['no_hp']; ?>">
                            Edit
                        </button>
                        <a href="?hapus=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Tambah Data -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kepala Sekolah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="text" name="nama_sekolah" class="form-control mb-2" placeholder="Nama Sekolah" required>
                    <input type="text" name="nama_kepsek" class="form-control mb-2" placeholder="Nama Kepala Sekolah" required>
                    <input type="text" name="no_hp" class="form-control mb-2" placeholder="No. Handphone">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <!-- Modal Edit Data -->
    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Kepala Sekolah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit-id">
                        <input type="text" name="nama_sekolah" id="edit-nama_sekolah" class="form-control mb-2" required>
                        <input type="text" name="nama_kepsek" id="edit-nama_kepsek" class="form-control mb-2" required>
                        <input type="text" name="no_hp" id="edit-no_hp" class="form-control mb-2">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="edit" class="btn btn-warning">Simpan Perubahan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function () {
        $("#searchInput").on("keyup", function () {
            var value = $(this).val().toLowerCase(); // Ambil input dan ubah menjadi huruf kecil
            $("#schoolHeadTable tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1); 
            });
        });
    });
    </script>

    <script>
        $(document).on("click", ".edit-btn", function() {
            $("#edit-id").val($(this).data("id"));
            $("#edit-nama_sekolah").val($(this).data("nama_sekolah"));
            $("#edit-nama_kepsek").val($(this).data("nama_kepsek"));
            $("#edit-no_hp").val($(this).data("no_hp"));
        });
    </script>

</body>
</html>