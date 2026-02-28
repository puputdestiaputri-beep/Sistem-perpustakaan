<?php
include "koneksi.php";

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

if (!isset($_GET['id_judul'])) {
    echo "<div class='box'>ID buku tidak ditemukan!</div>";
    exit;
}

$id_judul = $_GET['id_judul'];

$query = "DELETE FROM buku WHERE id_judul='$id_judul'";

if (mysqli_query($koneksi, $query)) {
    echo "<div class='box'>Data buku berhasil dihapus<br><a href='lihat_buku.php'>Kembali ke Daftar Buku</a></div>";
} else {
    echo "<div class='box'>Gagal menghapus data: " . mysqli_error($koneksi) . "</div>";
}
?>
