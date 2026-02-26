
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Beranda Siswa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f3f3f3;
        }

        .card-custom {
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(138, 120, 78, 0.25);
        }

        .card-header {
            background-color: #8A784E;
            color: white;
            border-radius: 16px 16px 0 0;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .list-group-item {
            font-size: 1.15rem;
            border: none;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .list-group-item i {
            margin-right: 12px;
            font-size: 1.3rem;
            color: #8A784E;
            transition: color 0.3s ease;
        }

        .list-group-item a {
            color: #4a4328;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .list-group-item:hover, .list-group-item:focus-within {
            background-color: #8A784E;
            border-radius: 12px;
        }

        .list-group-item:hover i, .list-group-item:focus-within i {
            color: white;
        }

        .list-group-item:hover a, .list-group-item:focus-within a {
            color: white;
        }

        /* Logout style */
        .list-group-item.logout a {
            color: #dc3545;
        }

        .list-group-item.logout:hover, .list-group-item.logout:focus-within {
            background-color: #f8d7da;
        }

        .list-group-item.logout:hover a, .list-group-item.logout:focus-within a {
            color: #a71d2a;
        }
    </style>
</head>
<body>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow card-custom">
        <div class="card-header text-center">
          <h4><i class="bi bi-person-circle me-2"></i>Beranda Siswa</h4>
        </div>
        <div class="card-body">
          <ul class="list-group">
            <li class="list-group-item">
              <a href="daftareks.php" class="d-flex align-items-center">
                <i class="bi bi-building-fill"></i> Lihat Daftar Ekstrakulikuler
              </a>
            </li>
            <li class="list-group-item">
              <a href="pendaftaran.php" class="d-flex align-items-center">
                <i class="bi bi-pencil-square"></i> Pendaftaran Ekstrakulikuler
              </a>
            </li>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
