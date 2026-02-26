<?php
$nama = $_GET['nama'] ?? 'Siswa';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Gagal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5 text-center">
        <div class="alert alert-danger">
            <h4 class="alert-heading">Gagal Mendaftar</h4>
            <p>Maaf, <?= htmlspecialchars($nama) ?> sudah mendaftar ini sebelumnya</p>
            <a href="pendaftaran.php" class="btn btn-outline-danger">Coba Lagi</a>
        </div>
    </div>
</body>
</html>
