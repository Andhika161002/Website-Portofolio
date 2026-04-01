<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
require 'function.php';
$mahasiswa = query("SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- DataTables -->
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f8fafc;
    }
    .header {
      background: #3498db;
      color: white;
      padding: 12px 20px;
    }
    .header .user-menu img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      margin-right: 8px;
    }
    .btn-edit {
      background: #2ecc71;
      color: white;
    }
    .btn-hapus {
      background: #e74c3c;
      color: white;
    }
    .btn-kode {
      background: #f1c40f;
      color: black;
    }
    .btn-sm {
      margin: 2px;
    }
    .table img {
      border-radius: 8px;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <div class="header d-flex justify-content-between align-items-center">
    <h4 class="mb-0">📚 My Achievment and Journey</h4>
    <div class="dropdown user-menu">
      <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
        <img src="https://via.placeholder.com/35" alt="user">
        <span>Admin</span>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="#">Profil</a></li>
        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>

  <!-- Konten -->
  <div class="container mt-4">
    <div class="d-flex justify-content-end mb-3">
      <a href="tambah.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah</a>
    </div>

    <table id="tabelMahasiswa" class="table table-striped table-bordered align-middle">
      <thead class="table-primary text-center">
        <tr>
          <th>No</th>
          <th>Penyelenggara</th>
          <th>Nama Sertifikat</th>
          <th>Email</th>
          <th>Tahun</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; foreach($mahasiswa as $row): ?>
          <tr>
            <td class="text-center"><?= $i++; ?></td>
            <td class="text-center"><img src="img/<?= $row['gambar']; ?>" width="60"></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['jurusan']; ?></td>
            <td class="text-center">
              <a href="ubah.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-edit"><i class="bi bi-pencil-square"></i></a>
              <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin?')" class="btn btn-sm btn-hapus"><i class="bi bi-trash"></i></a>
              <a href="kodeqr.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-kode"><i class="bi bi-qr-code"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

<!-- Script -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
  $(document).ready(function() {
    $('#tabelMahasiswa').DataTable({
      language: {
        url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
      }
    });
  });
</script>
</body>
</html>
