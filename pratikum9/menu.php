<!DOCTYPE html>
<html lang="en">
<head>
  <title>Siakad V.Kelompok 6</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container-fluid p-5 bg-primary text-white text-center">
  <h1>Sistem Akademik Mahasiswa Versi Kelompok 6</h1>
  <p>Universitas Muhammadiyah Bengkulu</p> 
</div>
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
  <div class="container-fluid">
   <a class="navbar-brand" href="menu.php">
    <img src="https://cdn-icons-png.flaticon.com/128/3429/3429402.png" 
    class="rounded-circle" width="50px" height="50px">
   </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mynavbar">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="daftar.php" target="framemenu">Mahasiswa Baru</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="prodi.php" target="framemenu">Program Studi</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="pengaturan.php" target="framemenu">Pengaturan Pengguna</a>
        </li>
    <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Laporan
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="daftarmahasiswa.php" target="framemenu">Daftar Mahasiswa</a></li>
            <li><a class="dropdown-item" href="daftarprodi.php" target="framemenu">Daftar Program Studi</a></li>
          </ul>
        </li>
          </ul>
<form class="d-flex me-3">
    <input class="form-control me-2" type="text" placeholder="Search">
    <button class="btn btn-primary" type="button">Search</button>
</form>

<a href="index.php" class="btn btn-danger rounded-pill ms-2 px-4">Logout</a>
    </div>
  </div>
</nav>
<div class="container mt-5">
  <iframe src="beranda.php" name="framemenu" width="100%" height="800px"></iframe>
</div>

</body>
</html>
