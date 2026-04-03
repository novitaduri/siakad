<!DOCTYPE html>
<html lang="en">
<head>
  <title>SIAKAD Versi Kelompok 6</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-3">
  <h2 class="bg-primary p-2 rounded-4 text-white d-flex justify-content-center">
    <img src="https://cdn-icons-png.flaticon.com/128/3429/3429328.png" class="rounded-circle bg-success" width="100px" height="100px">
    <p class="text-center">SIAKAD V.Kelompok 6 <br>
    Daftar Mahasiswa Baru</p>
    <img src="https://cdn-icons-png.flaticon.com/128/2940/2940652.png" class="rounded-circle bg-success" width="100px" height="100px">
    </h2>
    <form method="post" action="simpanmaba.php" class="bg-info p-3 rounded-5">
  <div class="form-group row">
    <label for="Email" class="col-4 col-form-label">Email</label> 
    <div class="col-8">
      <input id="Email" name="Email" placeholder="Ketik email aktif mahasiswa" type="email" required="required" class="form-control">
    </div>
  </div>
  <div class="form-group row">
    <label for="Password" class="col-4 col-form-label">Password</label> 
    <div class="col-8">
      <input id="Password" name="Password" placeholder="Gunakan huruf, angka dan simbol" type="password" class="form-control" required="required">
    </div>
  </div>
  <div class="form-group row">
    <label for="NPM" class="col-4 col-form-label">Nomor Pokok Mahasiswa</label> 
    <div class="col-8">
      <input id="NPM" name="NPM" placeholder="Ketik NPM yang didapat dari BAA atau Unit PMB" type="text" class="form-control">
    </div>
  </div>
  <div class="form-group row">
    <label for="Nama" class="col-4 col-form-label">Nama Mahasiswa</label> 
    <div class="col-8">
      <input id="Nama" name="Nama" type="text" class="form-control" required="required">
    </div>
  </div>
  <div class="form-group row">
    <label for="TempatLahir" class="col-4 col-form-label">Tempat Lahir</label> 
    <div class="col-8">
      <input id="TempatLahir" name="TempatLahir" type="text" class="form-control" required="required">
    </div>
  </div>
  <div class="form-group row">
    <label for="TanggalLahir" class="col-4 col-form-label">Tanggal Lahir</label> 
    <div class="col-8">
      <input id="TanggalLahir" name="TanggalLahir" placeholder="Ketik tanggal lahir sesuai Ijazah terakhir" type="date" class="form-control" required="required">
    </div>
  </div>
  <div class="form-group row">
    <label for="Agama" class="col-4 col-form-label">Agama</label> 
    <div class="col-8">
      <select id="Agama" name="Agama" class="custom-select" required="required">
        <option value="Islam">Islam</option>
        <option value="Kristen">Kristen</option>
        <option value="Hindu">Hindu</option>
        <option value="Buddha">Buddha</option>
      </select>
    </div>
  </div> 
<div class="form-group row">
    <label for="Alamat" class="col-4 col-form-label">Alamat</label>
    <div class="col-8">
        <textarea class="form-control" rows="5" id="Alamat" name="Alamat" placeholder="Masukkan alamat lengkap"></textarea>
    </div>
</div>
  <div class="form-group row">
    <div class="offset-4 col-8">
      <button name="submit" type="submit" class="btn btn-primary">Submit</button>
    </div>
  </div>
</form>
</div>
</body>
</html>