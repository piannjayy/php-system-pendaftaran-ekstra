<?php
$nama = $_GET['nama'] ?? 'Siswa';
$hari = $_GET['hari'] ?? 'hari';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Bentrok</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5 text-center">
        <div class="alert alert-warning">
            <h4 class="alert-heading">Jadwal Bentrok!</h4>
            <p>Maaf, <?= htmlspecialchars($nama) ?> sudah mendaftar ekskul lain pada <strong><?= htmlspecialchars($hari) ?></strong></p>
            <a href="pendaftaran.php" class="btn btn-outline-warning">Kembali ke Form</a>
        </div>
    </div>
</body>
</html>
