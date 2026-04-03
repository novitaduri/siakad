<!DOCTYPE html>
<html lang="en">
<head>
  <title>Data Mahasiswa - SIAKAD Versi Kelompok 6</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h3 class="text-center mb-4">📋 Daftar Data Mahasiswa</h3>

    <?php
    include_once('koneksi.php');

    // Query ambil semua data mahasiswa
    $sql = "SELECT * FROM mahasiswa ORDER BY WaktuDaftar DESC";
    $q = mysqli_query($koneksi, $sql);

    if(mysqli_num_rows($q) > 0){
    ?>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Email</th>
                <th>Password</th>
                <th>NPM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Agama</th>
                <th>Alamat</th>
                <th>Waktu Daftar</th>
            </tr>
        </thead>
        <tbody>

        <?php  
            $no = 1;
            while($row = mysqli_fetch_assoc($q)){
                echo "<tr>";
                echo "<td>".$no++."</td>";
                echo "<td>".$row['Email']."</td>";
                echo "<td>".$row['Password']."</td>";
                echo "<td>".$row['NPM']."</td>";
                echo "<td>".$row['Nama']."</td>";
                echo "<td>".$row['TempatLahir']."</td>";
                echo "<td>".$row['TanggalLahir']."</td>";
                echo "<td>".$row['Agama']."</td>";
                echo "<td>".$row['Alamat']."</td>";
                echo "<td>".$row['WaktuDaftar']."</td>";
                echo "</tr>";
            }
        ?>

        </tbody>
    </table>

    <?php
    } else {
        echo "<div class='alert alert-warning text-center'>Belum ada data mahasiswa yang tersimpan.</div>";
    }
    ?>

</div>

</body>
</html>
