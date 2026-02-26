<?php
$nama = $_GET['nama'] ?? 'Siswa';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Berhasil</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5 text-center">
        <div class="alert alert-success">
            <h4 class="alert-heading">Pendaftaran Berhasil!</h4>
            <p>Terimakasih, <?= htmlspecialchars($nama) ?> sudah mendaftar ekskul ini</p>
            <a href="pendaftaran.php" class="btn btn-outline-success">Kembali</a>
        </div>
    </div>
</body>
</html>
