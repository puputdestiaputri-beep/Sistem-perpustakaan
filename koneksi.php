<?php
$koneksi = mysqli_connect("localhost", "root", "", "perpustakaan");

if (!$koneksi) {
    echo "Koneksi gagal: " . mysqli_connect_error();
}
?>
