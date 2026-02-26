<?php
include 'koneksi.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
if (!empty($search)) {
    $data_ekstra = mysqli_query($koneksi, "SELECT * FROM ekstrakulikuler WHERE nm_eks LIKE '%$search%'");
} else {
    $data_ekstra = mysqli_query($koneksi, "SELECT * FROM ekstrakulikuler");
}
?> 

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ekstra</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f3f3f3;
        }

        .box-wrapper {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .header-title {
            background-color: #8A784E;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .btn-custom {
            background-color: #8A784E;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: #6d613f;
            color: white;
        }

        .table thead {
            background-color: #8A784E;
            color: #fff;
        }

        .table td, .table th {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="box-wrapper">
        <div class="header-title">
            <h2>Data Ekstrakurikuler</h2>
        </div>

        <form method="get" action="" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" placeholder="Cari ekstra..." value="<?= $search ?>" class="form-control">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-custom">Cari</button>
                <?php if (!empty($search)) { ?>
                    <a href="daftareks.php" class="btn btn-outline-secondary">Reset</a>
                <?php } ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Ekstrakurikuler</th>
                        <th>Hari</th>
                        <th>Jam</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($x = mysqli_fetch_array($data_ekstra)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $x['nm_eks'] ?></td>
                            <td><?= $x['hari'] ?></td>
                            <td><?= $x['jam'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="home.php" class="btn btn-outline-dark mt-3">← Kembali</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
