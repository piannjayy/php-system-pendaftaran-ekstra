<?php include "koneksi.php"; ?>

<?php
$ekskul = $koneksi->query("SELECT kode_e, nm_eks FROM ekstrakulikuler");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Form Pendaftaran Ekstrakurikuler</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f8f9fa;
        }

        .form-container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px 35px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: black;
            margin-bottom: 30px;
        }

        label {
            color: black;
            font-weight: 600;
        }

        .btn-custom {
            background-color: #8A784E;
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            font-weight: 600;
            border-radius: 8px;
            margin-top: 20px;
            transition: background-color 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #6d613f;
            color: white;
        }

        a.kembali-btn {
            display: inline-block;
            margin-top: 30px;
            background-color: #6d613f;
            color: white;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 580;
            transition: background-color 0.3s ease;
        }

        a.kembali-btn:hover {
            background-color: #4b4629;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h2>Form Pendaftaran Ekstrakurikuler</h2>
        <form action="prosesdaft.php" method="POST">
            <div class="mb-3">
                <label for="nis" class="form-label">NISN:</label>
                <input type="text" name="nis" id="nis" class="form-control" required />
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Siswa:</label>
                <input type="text" name="nama" id="nama" class="form-control" required />
            </div>

            <div class="mb-3">
                <label for="kelas" class="form-label">Kelas:</label>
                <input type="text" name="kelas" id="kelas" class="form-control" required />
            </div>

            <div class="mb-3">
                <label for="kode_e" class="form-label">Ekstrakurikuler:</label>
                <select name="kode_e" id="kode_e" class="form-select" required>
                    <option value="">-- Pilih Ekskul --</option>
                    <?php while ($row = $ekskul->fetch_assoc()): ?>
                        <option value="<?= $row['kode_e'] ?>"><?= $row['nm_eks'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-custom">Daftar</button>
        </form>
        <a href="home.php" class="kembali-btn">← Kembali</a>
    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>