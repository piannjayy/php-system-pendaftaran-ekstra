<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: login.php?pesan=belum_login");
    exit;
}
?>

<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : die("Error: ID tidak ditemukan!");

$query = mysqli_query($koneksi, "SELECT * FROM ekstrakulikuler WHERE kode_e='$id'");
$row = mysqli_fetch_assoc($query);
if (!$row) {
    die("Data tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Ekstrakurikuler</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f3f3f3;
        }

        .form-container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .btn-custom {
            background-color: #8A784E;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: #6d613f;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h3 class="mb-4 text-center">Edit Data Ekstrakurikuler</h3>

        <form action="proses.php?aksi=update" method="post">
            <input type="hidden" name="kode_e" value="<?php echo $row['kode_e']; ?>">

            <div class="mb-3">
                <label for="nm_eks" class="form-label">Nama Ekstrakurikuler</label>
                <input type="text" name="nm_eks" id="nm_eks" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="hari" class="form-label">Hari</label>
                <select name="hari" class="form-select" required>
                    <option value="">-- Pilih Hari --</option>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                    <option value="Sabtu">Sabtu</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="jam" class="form-label">Jam</label>
                <input type="time" name="jam" id="jam" class="form-control" required>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-custom">Simpan</button>
                <a href="ekstra.php" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
