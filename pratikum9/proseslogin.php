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
<div class="container mt-4">

<?php
if (isset($_POST['email']) && isset($_POST['pswd'])) {

    include_once('koneksi.php');

    $email = $_POST['email'];
    $pswd  = $_POST['pswd'];

    // ---- PREPARED STATEMENT (lebih aman) ----
    $stmt = $koneksi->prepare("SELECT * FROM mahasiswa WHERE Email = ? AND Password = ?");
    $stmt->bind_param("ss", $email, $pswd);
    $stmt->execute();
    $result = $stmt->get_result();
    $r = $result->fetch_assoc();

    if ($r) {
        // ---- Alert sukses ----
        echo '
        <div class="alert alert-success alert-dismissible fade show">
            <strong>Success!</strong> Selamat datang kembali.
        </div>
        ';

        // Delay 2 detik agar alert sempat muncul
        echo "
        <script>
            setTimeout(function() {
                window.location.href = 'menu.php';
            }, 2000);
        </script>";
    } else {
        // ---- Alert gagal ----
        echo '
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Gagal!</strong> Email atau password salah.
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
