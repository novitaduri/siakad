<!DOCTYPE html>
<html lang="en">
<head>
  <title>SIAKAD versi Kelompok 6</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
   .body {
    background-image:url("foto/background.png");
    background-size:cover;
    background-repeat:norepeat;
}
</style>

</head>
<body class="body">

<div class="container mt-3">
  <center class="bg-success border rounder-5">
  <h2>SIAKAD</h2>
    <img src="foto/logo.png" class="rounded-circle" width="50px" height="150px">
    </center>
  <form  method="post" action="proseslogin.php" class="bg-warning p-5">
    <div class="mb-3 mt-3">
      <label for="email">Email:</label>
      <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" autocomplete="off" required>
          
    </div>
    <div class="mb-3">
      <label for="pwd">Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="pswd">
    </div>
   
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

</body>
</html>
