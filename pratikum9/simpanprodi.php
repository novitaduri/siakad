<!DOCTYPE html>
<html lang="en">
<head>
  <title>Proses Pendaftaran</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil data dari form
    $nama       = $_POST['nama'] ?? '';
    $no_daftar  = $_POST['no_daftar'] ?? '';
    $pendidikan = $_POST['pendidikan'] ?? '';

    // Default nilai kosong
    $prodi1 = $prodi2 = $prodi3 = "";
    $pascasarjana = "";

    // Jika memilih sarjana
    if ($pendidikan == "sarjana") {
        $prodi1 = $_POST['prodi1'] ?? '';
        $prodi2 = $_POST['prodi2'] ?? '';
        $prodi3 = $_POST['prodi3'] ?? '';
    }

    // Jika memilih pascasarjana
    if ($pendidikan == "pasca") {
        $pascasarjana = $_POST['pascasarjana'] ?? '';
    }

    // Koneksi database
    include_once("koneksi.php");

    // Query simpan
    $sql = "INSERT INTO prodi
            (nama, no_daftar, pendidikan, prodi1, prodi2, prodi3, pascasarjana) 
            VALUES 
            ('$nama', '$no_daftar', '$pendidikan', '$prodi1', '$prodi2', '$prodi3', '$pascasarjana')";

    $q = mysqli_query($koneksi, $sql);

    if ($q) {
         // ---- Alert sukses ----
        echo '
        <div class="alert alert-success alert-dismissible fade show">
            <strong>Success!</strong> Record berhasil disimpan.
        </div>
        ';

        // Delay 2 detik agar alert sempat muncul
        echo "
        <script>
            setTimeout(function() {
                window.location.href = 'prodi.php';
            }, 2000);
        </script>";
    } else {
        // ---- Alert gagal ----
        echo '
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Gagal!</strong> Record tidak tersimpan.
        </div>
        ';

        // Kembali otomatis setelah 2 detik
        echo "
        <script>
            setTimeout(function() {
                window.history.back();
            }, 2000);
        </script>";
    }
}
?>


</div>
</body>
</html>
