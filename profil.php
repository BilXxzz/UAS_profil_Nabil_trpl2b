<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nim'])) {
    header("Location: index.php");
}

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM profil WHERE nim='$_SESSION[nim]'")
);
?>

<!DOCTYPE html>
<html>
<head>

<style>
  body {
    background-color: #fffbea;
    color: #000;
  }

  .bg-yellow {
    background-color: #ffc107 !important;
    color: #000 !important;
  }

  .btn-yellow {
  background-color: #ffc107 !important;
  color: #000000 !important;
  border: none !important;
}

.btn-yellow:hover {
  background-color: #e0a800 !important;
  color: #000000 !important;
}
.btn-gray {
  background-color: #adb5bd !important;
  color: #000000 !important;
  border: none !important;
}

.btn-gray:hover {
  background-color: #868e96 !important;
  color: #000000 !important;
}


  .card {
    border: none;
    border-radius: 12px;
  }

  .card-header {
    font-weight: 600;
  }

  input, textarea {
    color: #000 !important;
  }
</style>


  <title>Profil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow">
  <div class="card-header bg-yellow">
  Profil Mahasiswa
</div>

    <div class="card-body">
      <table class="table">
        <tr><th>NIM</th><td><?= $data['nim'] ?></td></tr>
        <tr><th>Nama</th><td><?= $data['nama'] ?></td></tr>
        <tr><th>No HP</th><td><?= $data['no_hp'] ?></td></tr>
        <tr><th>Email</th><td><?= $data['email'] ?></td></tr>
        <tr><th>Tgl Lahir</th><td><?= $data['tgl_lahir'] ?></td></tr>
        <tr><th>Alamat</th><td><?= $data['alamat'] ?></td></tr>
        <tr><th>Prodi</th><td><?= $data['prodi'] ?></td></tr>
      </table>

        <a href="edit.php" class="btn btn-gray">Edit Profil</a>
        <a href="logout.php" class="btn btn-gray">Logout</a>

    </div>
  </div>
</div>

</body>
</html>
