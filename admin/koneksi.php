<?php
$koneksi = mysqli_connect("localhost","root","","ekstrakulikuler");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>