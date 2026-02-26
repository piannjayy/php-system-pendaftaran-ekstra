<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $kode_e = $_POST['kode_e'];

    $cek_sama = $koneksi->query("SELECT * FROM pendaftaran WHERE nis='$nis' AND kode_e='$kode_e'");
    if ($cek_sama->num_rows > 0) {
        header("Location: gagal.php?nama=$nama");
        exit();
    }

    $jadwal = $koneksi->query("SELECT hari, jam FROM ekstrakulikuler WHERE kode_e = '$kode_e'");
    $data_jadwal = $jadwal->fetch_assoc();
    $hari = $data_jadwal['hari'];

    $cek_bentrok = $koneksi->query("
        SELECT * FROM pendaftaran p
        JOIN ekstrakulikuler e ON p.kode_e = e.kode_e
        WHERE p.nis = '$nis' AND e.hari = '$hari'
    ");

    if ($cek_bentrok->num_rows > 0) {
        header("Location: bentrok.php?nama=$nama&hari=$hari");
        exit();
    }

    $query = "INSERT INTO pendaftaran (nis, nama, kelas, kode_e) VALUES ('$nis', '$nama', '$kelas', '$kode_e')";
    if ($koneksi->query($query)) {
        header("Location: berhasil.php?nama=$nama");
        exit();
    } else {
        header("Location: gagal.php?pesan=Terjadi kesalahan saat menyimpan data.");
        exit();
    }
}
?>