<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: login.php?pesan=belum_login");
    exit;
}
?>

<?php include "koneksi.php"; ?>

<?php
$query = "
    SELECT 
        p.nis,
        p.nama AS nama_siswa,
        p.kelas,
        e.nm_eks,
        DATE(p.tgl_daftar) AS hari_daftar
    FROM pendaftaran p
    JOIN ekstrakulikuler e ON p.kode_e = e.kode_e
    ORDER BY p.tgl_daftar DESC
";

$result = $koneksi->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftar</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #eaeaea;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .wrapper-box {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .header-title {
            background-color: #8A784E;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .table thead {
            background-color: #8A784E;
            color: white;
        }

        tbody tr:hover {
            background-color: #f1f9ff;
        }
        
        .btn-outline-primary {
            border-radius: 30px;
            padding: 8px 20px;
            color:rgb(0, 0, 0);
            border-color:rgb(0, 0, 0);
            background-color: white;
            transition: 0.3s;
        }

        .btn-outline-primary:hover {
            background-color: #212529; 
            color: white;              
            border-color: #212529;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="wrapper-box">
        
        <div class="header-title">
            <h2>Data Pendaftar Ekstrakurikuler</h2>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nisn</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Ekstrakurikuler</th>
                        <th>Hari Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nis'] ?></td>
                            <td><?= $row['nama_siswa'] ?></td>
                            <td><?= $row['kelas'] ?></td>
                            <td><?= $row['nm_eks'] ?></td>
                            <td><?= $row['hari_daftar'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Tombol Kembali -->
        <a href="beranda.php" class="btn btn-outline-primary mt-4">&larr; Kembali</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
