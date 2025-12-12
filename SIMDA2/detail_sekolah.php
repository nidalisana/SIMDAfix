<?php
// Data Dummy Kepala Sekolah
$kepalaSekolah = [
    "SD NEGERI VIDYA QASANA" => "Dewi Rakhmawati, S.Pd., M.Si.",
    "SD NEGERI BUMIJO" => "Ratna Dewi, M.Pd.",
    "SD NEGERI JETIS 1" => "Andi Prasetyo, M.Pd.",
    "SD NEGERI JETIS 2" => "Budi Santoso, S.Pd.",
    "SD NEGERI GONDOLAYU" => "Surya Wijaya, S.Pd.",
];

// Ambil nama sekolah dari URL
$schoolName = $_GET['school'] ?? 'Sekolah Tidak Ditemukan';
$kepsek = $kepalaSekolah[$schoolName] ?? "Tidak Diketahui";

// Data Dummy Kelas
$classes = [
    ["kelas" => "1A", "wali" => "Pak Budi", "hp" => "081234567890", "siswa" => 27],
    ["kelas" => "1B", "wali" => "Bu Sari", "hp" => "081234567891", "siswa" => 28],
    ["kelas" => "1C", "wali" => "Pak Joko", "hp" => "081234567892", "siswa" => 20],
    ["kelas" => "2A", "wali" => "Bu Yuni", "hp" => "081234567893", "siswa" => 30],
    ["kelas" => "2B", "wali" => "Pak Rahmat", "hp" => "081234567894", "siswa" => 25],
    ["kelas" => "2C", "wali" => "Bu Indah", "hp" => "081234567895", "siswa" => 27],
    ["kelas" => "3A", "wali" => "Pak Dani", "hp" => "081234567896", "siswa" => 28],
    ["kelas" => "3B", "wali" => "Bu Lisa", "hp" => "081234567897", "siswa" => 28],
    ["kelas" => "3C", "wali" => "Pak Hadi", "hp" => "081234567898", "siswa" => 26],
    ["kelas" => "4A", "wali" => "Bu Rina", "hp" => "081234567899", "siswa" => 29],
    ["kelas" => "4B", "wali" => "Pak Agus", "hp" => "081234567900", "siswa" => 24],
    ["kelas" => "4C", "wali" => "Bu Wati", "hp" => "081234567901", "siswa" => 27],
    ["kelas" => "5A", "wali" => "Pak Surya", "hp" => "081234567902", "siswa" => 28],
    ["kelas" => "5B", "wali" => "Bu Dewi", "hp" => "081234567903", "siswa" => 30],
    ["kelas" => "5C", "wali" => "Pak Ridwan", "hp" => "081234567904", "siswa" => 25],
    ["kelas" => "6A", "wali" => "Bu Fira", "hp" => "081234567905", "siswa" => 29],
    ["kelas" => "6B", "wali" => "Pak Hendro", "hp" => "081234567906", "siswa" => 28],
    ["kelas" => "6C", "wali" => "Bu Nani", "hp" => "081234567907", "siswa" => 26],
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="detail-sekolah-page">
<?php include 'sidebar.php'; ?>
    <!-- Toggle Button -->
    <button class="toggle-btn" id="toggleSidebar"><i class="bi bi-list"></i></button>
    

<div class="content">
        <div class="header">
            <img src="assets/logo_dinas.png" alt="Logo">
        </div>
    <h1><?php echo $schoolName; ?></h1>
    <h4><?php echo $kepsek; ?></h4>
    <div class="d-flex justify-content-between align-items-center mt-3">
  
    <!-- Tambahkan hidden input untuk menyimpan data kelas -->
    <form method="post" action="laporan.php">
    <input type="hidden" id="totalStudentsInput" name="total_students" value="<?php echo array_sum(array_column($classes, 'siswa')); ?>">
    <input type="hidden" name="school_name" value="<?php echo $schoolName; ?>">
    <input type="hidden" name="kepsek" value="<?php echo $kepsek; ?>">
    <input type="hidden" id="statusInput" name="status" value="">
    <input type="hidden" id="classDataInput" name="class_data" value="">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-download"></i> Unduh Laporan
    </button>
</form>

</div>

    <table class="table table-striped mt-3">
    <thead class="table-warning">
        <tr class="text-center">
            <th class="text-center">No.</th>
            <th class="text-center">Kelas</th>
            <th class="text-center">Wali Kelas</th>
            <th class="text-center">No. Handphone</th>
            <th class="text-center">Jumlah Siswa</th>
            <th class="text-center">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($classes as $index => $class): ?>
            <tr class="text-center">
                <td><?php echo $index + 1; ?></td>
                <td><?php echo $class['kelas']; ?></td>
                <td><?php echo $class['wali']; ?></td>
                <td><?php echo $class['hp']; ?></td>
                <td class="d-flex justify-content-center align-items-center">
                    <button class="btn btn-outline-secondary btn-sm tambah-siswa me-1" data-index="<?php echo $index; ?>">+</button>
                    <input type="text" class="form-control text-center jumlah-siswa" id="siswa-<?php echo $index; ?>" value="<?php echo $class['siswa']; ?>" style="width: 50px;" readonly>
                    <button class="btn btn-outline-secondary btn-sm kurang-siswa ms-1" data-index="<?php echo $index; ?>">-</button>
                </td>
                <td class="status-siswa" id="status-<?php echo $index; ?>">
                    <?php 
                        if ($class['siswa'] < 28) {
                            echo "<span class='text-success'>Available</span>";
                        } elseif ($class['siswa'] == 28) {
                            echo "<span class='text-warning'>Full</span>";
                        } else {
                            echo "<span class='text-danger'>Over</span>";
                        }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<script>
   // Perbaikan fungsi updateTotalStudents
function updateTotalStudents() {
    let totalStudents = 0;
    let classData = [];

    // Loop untuk mengambil data dari setiap baris kelas
    $(".jumlah-siswa").each(function() {
        const jumlahSiswa = parseInt($(this).val());
        totalStudents += jumlahSiswa;
        
        // Mendapatkan data dari baris tabel
        const tableRow = $(this).closest('tr');
        const kelasInfo = tableRow.find('td:nth-child(2)').text();
        const waliKelas = tableRow.find('td:nth-child(3)').text();
        const noHP = tableRow.find('td:nth-child(4)').text();
        
        // Menambahkan data kelas ke array
        classData.push({
            kelas: kelasInfo,
            wali: waliKelas,
            hp: noHP,
            siswa: jumlahSiswa
        });
    });

    // Perbarui input hidden dengan total siswa terbaru
    $("#totalStudentsInput").val(totalStudents);
    
    // Simpan data kelas ke input hidden dalam format JSON
    $("#classDataInput").val(JSON.stringify(classData));

    // Tentukan status keseluruhan
    let status = "Available";
    if (totalStudents == 504) {
        status = "Full";
    } else if (totalStudents > 504) {
        status = "Over";
    }

    // Simpan status ke input hidden
    $("#statusInput").val(status);
    
    console.log("Data updated: ", {
        totalStudents: totalStudents,
        status: status,
        classData: classData
    });
}

$(document).ready(function() {
    // Inisialisasi - update data saat halaman dimuat
    updateTotalStudents();
    
    // Tangani klik tombol tambah/kurang
    $(".tambah-siswa, .kurang-siswa").click(function() {
        let index = $(this).data("index");
        let siswaElement = $("#siswa-" + index);
        let statusElement = $("#status-" + index);
        let jumlahSiswa = parseInt(siswaElement.val());

        // Tambah atau kurang siswa sesuai tombol yang ditekan
        if ($(this).hasClass("tambah-siswa")) {
            jumlahSiswa++;
        } else if ($(this).hasClass("kurang-siswa") && jumlahSiswa > 0) {
            jumlahSiswa--;
        }

        // Update jumlah siswa di input
        siswaElement.val(jumlahSiswa);

        // Update status per kelas
        if (jumlahSiswa < 28) {
            statusElement.html("<span class='text-success'>Available</span>");
        } else if (jumlahSiswa == 28) {
            statusElement.html("<span class='text-warning'>Full</span>");
        } else {
            statusElement.html("<span class='text-danger'>Over</span>");
        }
        
        // Update total setiap kali ada perubahan
        updateTotalStudents();
    });
    
    // Pastikan data terupdate sebelum form disubmit
    $("form[action='laporan.php']").on('submit', function() {
        updateTotalStudents();
        return true;
    });
});
/*function updateTotalStudents() {
    let totalStudents = 0;
    let classData = [];

    // Loop untuk mengambil data dari setiap baris kelas
    $(".jumlah-siswa").each(function(index) {
        const jumlahSiswa = parseInt($(this).val());
        totalStudents += jumlahSiswa;
        
        // Mendapatkan data dari baris tabel
        const tableRow = $(this).closest('tr');
        const kelasInfo = tableRow.find('td:nth-child(2)').text();
        const waliKelas = tableRow.find('td:nth-child(3)').text();
        const noHP = tableRow.find('td:nth-child(4)').text();
        
        // Menambahkan data kelas ke array
        classData.push({
            kelas: kelasInfo,
            wali: waliKelas,
            hp: noHP,
            siswa: jumlahSiswa
        });
    });

    // Perbarui input hidden dengan total siswa terbaru
    $("#totalStudentsInput").val(totalStudents);
    
    // Simpan data kelas ke input hidden dalam format JSON
    $("#classDataInput").val(JSON.stringify(classData));

    // Tentukan status keseluruhan
    let status = "Available";
    if (totalStudents == 504) {
        status = "Full";
    } else if (totalStudents > 504) {
        status = "Over";
    }

    // Simpan status ke input hidden
    $("#statusInput").val(status);*/

</script>
</body>
</html>



