<?php
include 'koneksi.php';

$aksi = $_GET['aksi'];

if ($aksi == "tambah") {
    $kode_e = $_POST['kode_e'];
    $nm_eks = $_POST['nm_eks'];
    $hari = $_POST['hari'];
    $jam = $_POST ['jam'];

    mysqli_query($koneksi, "INSERT INTO ekstrakulikuler (kode_e, nm_eks, hari, jam) VALUES ('$kode_e', '$nm_eks', '$hari', '$jam')");

    header("location:ekstra.php");

} elseif ($aksi == "update") {
    $kode_e = $_POST['kode_e'];
    $nm_eks = $_POST['nm_eks'];
    $hari = $_POST['hari'];
    $jam = $_POST ['jam'];

    
    mysqli_query($koneksi, "UPDATE ekstrakulikuler SET nm_eks='$nm_eks', hari='$hari', jam='$jam' WHERE kode_e='$kode_e'");

    header("location:ekstra.php");

} elseif ($aksi == "hapus") {
    $id = $_GET['id'];
    $cek = mysqli_query($koneksi, "SELECT * FROM pendaftaran WHERE kode_e='$id'");
    
    if (mysqli_num_rows($cek) > 0) {
        header("location:ekstra.php?pesan=gagal_hapus");
    } else {
        mysqli_query($koneksi, "DELETE FROM ekstrakulikuler WHERE kode_e='$id'");
        header("location:ekstra.php?pesan=berhasil_hapus");
    }
}

?>
