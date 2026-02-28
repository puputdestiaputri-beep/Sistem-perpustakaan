<?php
include "koneksi.php";

if (!isset($_GET['id_judul'])) {
    echo "ID Buku tidak ditemukan!";
    exit;
}

$id_judul = $_GET['id_judul'];
$result = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_judul='$id_judul'");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "Data buku tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Buku</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7c5d8;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 450px;
            background: white;
            margin: 40px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #e1b6d3;
            border-radius: 5px;
            margin-top: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #f7c5d8;
            background: ;
            border: none;
            color: white;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #f7c5d8;
        }

        nav {
            text-align: center;
            padding: 15px;
            background: #f7c5d8;
            background:#;
            color: white;
        }

        nav a {
            color: white;
            font-weight: bold;
            text-decoration: none;
            margin: 0 10px;
        }

        nav a:hover {
            text-decoration: underline;
        }
    </style>

</head>
<body>

<nav>
    <a href="tambah_buku.php">Tambah Buku</a> |
    <a href="lihat_buku.php">Lihat Buku</a>
</nav>

<div class="container">
    <h2>Edit Data Buku</h2>

    <form action="proses_update.php" method="POST">
        <input type="hidden" name="id_judul" value="<?= $data['id_judul'] ?>">

        <label>Judul</label>
        <input type="text" name="judul" value="<?= $data['judul'] ?>">

        <label>Penulis</label>
        <input type="text" name="penulis" value="<?= $data['penulis'] ?>">

        <label>Penerbit</label>
        <input type="text" name="penerbit" value="<?= $data['penerbit'] ?>">

        <label>Tahun Terbit</label>
        <input type="text" name="tahun_terbit" value="<?= $data['tahun_terbit'] ?>">

        <button type="submit">Update Data</button>
    </form>
</div>

</body>
</html>
