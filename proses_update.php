<?php
include "koneksi.php";

if (!isset($_POST['id_judul'])) {
    echo "Halaman ini tidak dapat diakses langsung!";
    exit;
}

$id_judul     = $_POST['id_judul'];
$judul        = $_POST['judul'];
$penulis      = $_POST['penulis'];
$penerbit     = $_POST['penerbit'];
$tahun_terbit = $_POST['tahun_terbit'];

echo "<style>
body { font-family: Arial; background: #f3f7ff; text-align:center; padding-top:40px; }
.box {
    display:inline-block;
    padding:20px;
    background:white;
    width:400px;
    border-radius:10px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}
a { display:block; margin-top:15px; text-decoration:none; color:#3498db; font-weight:bold; }
</style>";

if (empty($judul) || empty($penulis) || empty($penerbit) || empty($tahun_terbit)) {
    echo "<div class='box'>Semua field wajib diisi untuk update data!</div>";
    exit;
}

if (!is_numeric($tahun_terbit)) {
    echo "<div class='box'>Tahun terbit harus berupa angka!</div>";
    exit;
}

$query = "UPDATE buku SET 
            judul='$judul',
            penulis='$penulis',
            penerbit='$penerbit',
            tahun_terbit='$tahun_terbit'
          WHERE id_judul='$id_judul'";

if (mysqli_query($koneksi, $query)) {
    echo "<div class='box'>Data buku berhasil diperbarui<br><a href='lihat_buku.php'>Kembali ke daftar buku</a></div>";
} else {
    echo "<div class='box'>Error: " . mysqli_error($koneksi) . "</div>";
}
?>
