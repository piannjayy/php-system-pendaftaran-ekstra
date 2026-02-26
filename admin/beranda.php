<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: login.php?pesan=belum_login");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Petugas</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS Kustom -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card-custom {
            border-radius: 16px;
        }

        .card-header {
            background-color: #8A784E;
            color: white;
            border-radius: 16px 16px 0 0;
        }

        .list-group-item {
            font-size: 1.1rem;
        }

        .list-group-item i {
            margin-right: 10px;
        }

        .list-group-item:last-child {
            color: #dc3545;
        }

        .list-group-item:last-child:hover {
            background-color: #f8d7da;
        }
    </style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow card-custom">
        <div class="card-header text-center">
          <h4><i class="bi bi-person-circle me-2"></i>Selamat datang di beranda petugas, <?= $username ?>!</h4>
        </div>
        <div class="card-body">
          <ul class="list-group">
            <li class="list-group-item">
              <a href="ekstra.php" class="text-decoration-none text-dark d-flex align-items-center">
                <i class="bi bi-building-fill"></i> Ekstrakurikuler
              </a>
            </li>
            <li class="list-group-item">
              <a href="daftar.php" class="text-decoration-none text-dark d-flex align-items-center">
                <i class="bi bi-file-earmark-text-fill"></i> Data Pendaftar
              </a>
            </li>
            <li class="list-group-item">
              <a href="logout.php" class="text-decoration-none d-flex align-items-center text-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
              </a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
