<!DOCTYPE html>
<html lang="en">
<head>
  <title>SIAKAD Versi RANI</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-3">
<?php
if (isset($_POST['NPM']) && isset($_POST['Email'])) {

    $Email         = $_POST['Email'];
    $Password      = $_POST['Password'];
    $NPM           = $_POST['NPM'];
    $Nama          = $_POST['Nama'];
    $TempatLahir   = $_POST['TempatLahir'];
    $TanggalLahir  = $_POST['TanggalLahir'];
    $Agama         = $_POST['Agama'];
    $Alamat        = $_POST['Alamat'];

    include_once('koneksi.php');

    $sql = "INSERT INTO mahasiswa 
           (Email, Password, Nama, NPM, TempatLahir, TanggalLahir, Agama, WaktuDaftar, Alamat)
           VALUES 
           ('".$Email."', '".$Password."', '".$Nama."', '".$NPM."', '".$TempatLahir."',
            '".$TanggalLahir."', '".$Agama."', NOW(), '".$Alamat."')";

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
                window.location.href = 'daftar.php';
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
