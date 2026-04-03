<!DOCTYPE html>
<html lang="en">
<head>
  <title>SIAKAD V 7.4 2025 - Form Pendaftaran</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background: none;
      font-family: Arial, sans-serif;
    }

    .header-box {
      background: linear-gradient(45deg, #9bf7a8, #8fd3fe);
    }

    .form-box {
      background: linear-gradient(45deg, #8fd3fe, #9bf7a8);
    }

    .section-title {
      font-weight: bold;
      margin-top: 20px;
      padding-bottom: 10px;
      border-bottom: 2px solid #0a5fa8;
    }
  </style>
</head>

<body>

<div class="container mt-4">

  <center class="header-box border rounded-5 p-3 text-dark shadow-lg">
    <h2 class="fw-bold">FORM PENDAFTARAN SIAKAD 2025</h2>

    <img 
      src="foto/logo.png" 
      class="rounded-circle border"
      width="80" height="80" 
      alt="Logo"
    >
  </center>

  <form class="form-box p-5 mt-3 text-dark rounded-4 shadow" 
        action="simpanprodi.php" 
        method="POST">

<form class="form-box p-5 mt-3 text-dark rounded-4 shadow" 
      action="simpanprodi.php" 
      method="POST"
      autocomplete="off">

    <h4 class="section-title">Data Diri</h4>

    <div class="mb-3">
      <label class="fw-bold">Nama</label>
      <input name="nama" type="text" class="form-control"
             autocomplete="off" required>
    </div>

    <div class="mb-3">
      <label class="fw-bold">No Pendaftaran</label>
      <input name="no_daftar" type="text" class="form-control"
             autocomplete="off" required>
    </div>

    <h4 class="section-title">Pendidikan</h4>

    <div class="mb-3">
      <div class="form-check form-check-inline">
        <input name="pendidikan" id="sarjana" type="radio" class="form-check-input" value="sarjana">
        <label for="sarjana" class="form-check-label fw-bold">Sarjana</label>
      </div>

      <div class="form-check form-check-inline">
        <input name="pendidikan" id="pasca" type="radio" class="form-check-input" value="pasca">
        <label for="pasca" class="form-check-label fw-bold">Pasca Sarjana</label>
      </div>
    </div>

    <!-- SARJANA LIST -->
    <div id="sarjana-list" style="display:none;">
      <h5 class="fw-bold mt-3">Pilih Program Studi (Prioritas 1 - 3)</h5>

      <!-- PRIORITAS 1 -->
      <div class="mb-3">
        <label class="fw-bold">Prioritas 1</label>
        <select class="form-control" name="prodi1"></select>
      </div>

      <!-- PRIORITAS 2 -->
      <div class="mb-3">
        <label class="fw-bold">Prioritas 2</label>
        <select class="form-control" name="prodi2"></select>
      </div>

      <!-- PRIORITAS 3 -->
      <div class="mb-3">
        <label class="fw-bold">Prioritas 3</label>
        <select class="form-control" name="prodi3"></select>
      </div>
    </div>

    <!-- PASCA LIST -->
    <div id="pasca-list" style="display:none;">
      <h5 class="fw-bold mt-3">Pilih Program Studi Pasca Sarjana</h5>

      <div class="mb-3">
        <select class="form-control" name="pascasarjana"></select>
      </div>
    </div>

    <button type="submit" class="btn btn-dark fw-bold">Submit</button>

  </form>

</div>

<script>
// =====================================
// LIST PRODI SARJANA (S1)
// =====================================
const sarjanaProdi = [
  // FKIP
  "Pendidikan Ekonomi",
  "Pendidikan Bahasa Indonesia",
  "Pendidikan Matematika",
  "Pendidikan Biologi",
  "Pendidikan Bahasa Inggris",
  "Pendidikan Fisika",
  "Pendidikan Sejarah",

  // FEB
  "Manajemen",
  "Akuntansi",

  // FPP
  "Agribisnis",
  "Agroteknologi",
  "Peternakan",

  // FIKES
  "Ilmu Keperawatan",
  "Kesehatan Masyarakat",

  // FT
  "Teknik Informatika",
  "Sistem Informasi",
  "Arsitektur"
];

// =====================================
// LIST PRODI PASCASARJANA
// =====================================
const pascaProdi = [
  "Magister Manajemen",
  "Magister Hukum",
  "Magister Administrasi Publik",
  "Magister Pendidikan",
  "Profesi Ners"
];

// Target div
const sarjanaDiv = document.getElementById("sarjana-list");
const pascaDiv = document.getElementById("pasca-list");

// Event perubahan radio
document.getElementById("sarjana").addEventListener("change", function() {
  sarjanaDiv.style.display = "block";
  pascaDiv.style.display = "none";
  loadSarjana();
});

document.getElementById("pasca").addEventListener("change", function() {
  sarjanaDiv.style.display = "none";
  pascaDiv.style.display = "block";
  loadPasca();
});

// LOAD DATA PRODI S1
function loadSarjana() {
  document.querySelectorAll("#sarjana-list select").forEach(select => {
    select.innerHTML = "<option value=''>-- Pilih Program Studi --</option>" +
      sarjanaProdi.map(p => `<option value="${p}">${p}</option>`).join("");
  });
}

// LOAD DATA PASCA
function loadPasca() {
  document.querySelector("#pasca-list select").innerHTML =
    "<option value=''>-- Pilih Program Studi --</option>" +
    pascaProdi.map(p => `<option value="${p}">${p}</option>`).join("");
}
</script>

</body>
</html>
