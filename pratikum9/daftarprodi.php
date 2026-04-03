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
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No Daftar</th>
            <th>Nama</th>
            <th>Pendidikan</th>
            <th>Prodi 1</th>
            <th>Prodi 2</th>
            <th>Prodi 3</th>
            <th>Pascasarjana</th>
        </tr>
    </thead>
    <tbody>

     <?php
    include_once('koneksi.php');
        $query2 = "SELECT * FROM prodi ORDER BY no_daftar ASC";
        $result2 = mysqli_query($koneksi, $query2);
        if ($result2) {
            while ($row2 = mysqli_fetch_assoc($result2)) {
                echo "<tr>
                        <td>{$row2['no_daftar']}</td>
                        <td>{$row2['nama']}</td>
                        <td>{$row2['pendidikan']}</td>
                        <td>{$row2['prodi1']}</td>
                        <td>{$row2['prodi2']}</td>
                        <td>{$row2['prodi3']}</td>
                        <td>{$row2['pascasarjana']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>Data tidak ditemukan</td></tr>";
        }
      ?>
    </tbody>
</table>

<a href="menu.php" class="btn btn-primary mt-3">Kembali ke Menu</a>

</div>
</body>
</html>



