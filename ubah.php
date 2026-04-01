<?php 
session_start();
require 'function.php';
if (!isset($_SESSION["login"])){
    header("Location:login.php");
    exit;
}

$id = $_GET["id"];
$mhs = query("SELECT * FROM mahasiswa WHERE id = $id")[0];

if (isset($_POST["submit"])) {
    if (ubah($_POST) > 0) {
        echo "
            <script>
                alert('Data berhasil diubah!');
                document.location.href = 'index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data gagal diubah!');
                document.location.href = 'index.php';
            </script>
        ";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f5f7fa;
      font-family: 'Segoe UI', Arial, sans-serif;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
    }
    .card-header {
      background: #2c3e50;
      color: white;
      border-radius: 12px 12px 0 0;
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">✏ Edit Data Mahasiswa</h5>
        </div>
        <div class="card-body">
          <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $mhs['id']; ?>">

            <div class="mb-3">
              <label for="npm" class="form-label">No</label>
              <input type="text" class="form-control" id="npm" name="npm" value="<?= $mhs['npm']; ?>" required>
            </div>

            <div class="mb-3">
              <label for="nama" class="form-label">Certificate Name</label>
              <input type="text" class="form-control" id="nama" name="nama" value="<?= $mhs['nama']; ?>" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" value="<?= $mhs['email']; ?>" required>
            </div>

            <div class="mb-3">
              <label for="jurusan" class="form-label">Years</label>
              <input type="text" class="form-control" id="jurusan" name="jurusan" value="<?= $mhs['jurusan']; ?>" required>
            </div>

            <div class="mb-3">
              <label for="gambar" class="form-label">Penyelenggara</label><br>
              <img src="img/<?= $mhs['gambar']; ?>" width="80" class="mb-2 rounded">
              <input type="file" class="form-control" id="gambar" name="gambar">
            </div>

            <div class="d-flex justify-content-between">
              <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
              <button type="submit" name="submit" class="btn btn-success">💾 Simpan Perubahan</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
