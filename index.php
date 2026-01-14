<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi & Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
    background-color: #ffc107;
    color: #000;
    border: none;
  }

  .btn-yellow:hover {
    background-color: #e0a800;
    color: #000;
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

</head>
<body class="bg-light">

<div class="container py-5">
  <h3 class="text-center mb-4">Sistem Profil Mahasiswa</h3>

  <div class="row">
    <!-- REGISTRASI -->
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-yellow text-black">
          Registrasi
        </div>
        <div class="card-body">
          <form action="proses.php" method="POST">
            <input type="hidden" name="aksi" value="regis">

            <input class="form-control mb-2" name="nim" placeholder="NIM" required>
            <input class="form-control mb-2" name="nama" placeholder="Nama" required>
            <input class="form-control mb-2" name="no_hp" placeholder="No HP" required>
            <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
            <input class="form-control mb-2" name="sandi" type="password" placeholder="Password" required>
            <input class="form-control mb-2" name="tgl_lahir" type="date" required>
            <textarea class="form-control mb-2" name="alamat" placeholder="Alamat"></textarea>
            <input class="form-control mb-3" name="prodi" placeholder="Program Studi" required>

            <button class="btn btn-gray w-100">Daftar</button>
          </form>
        </div>
      </div>
    </div>

    <!-- LOGIN -->
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-yellow text-black">
          Login
        </div>
        <div class="card-body">
          <form action="proses.php" method="POST">
            <input type="hidden" name="aksi" value="login">

            <input class="form-control mb-3" name="nim" placeholder="NIM" required>
            <input class="form-control mb-3" name="sandi" type="password" placeholder="Password" required>

            <button class="btn btn-gray w-100">Login</button>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
