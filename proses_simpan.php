<?php
include "koneksi.php";

$judul  = $_POST['judul'];
$penulis = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun_terbit'];

if ($judul=="" || $penulis=="" || $penerbit=="" || $tahun=="") {
?>
    <script>
        alert("Eror mysql!");
        window.location = 'tambah_buku.php';
    </script>
<?php
    exit;
}

$simpan = mysqli_query($koneksi,
    "INSERT INTO buku SET
        judul = '$judul',
        penulis = '$penulis',
        penerbit = '$penerbit',
        tahun_terbit = '$tahun'"
);

if ($simpan) {
?>
    <script>
        alert("Data buku berhasil disimpan");
        window.location = 'lihat_buku.php';
    </script>
<?php
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>