<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>

    <style>
        /* === BABY PINK FORM PAGE === */
        .form-container {
            width: 40%;
            margin: 40px auto;
            background: #f7c5d8;
            padding: 30px;
            border-radius: 15px;
            border: 2px solid #f7c5d8;
            box-shadow: 0px 4px 10px rgba(255, 182, 193, 0.4);
        }

        .form-container h3 {
            text-align: center;
            color: #fff0f6;
            margin-bottom: 25px;
        }

        /* Label */
        .form-container label {
            font-size: 16px;
            font-weight: bold;
            color: #c24f74;
        }

        /* Input Box */
        .form-container input[type="text"],
        .form-container input[type="number"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px 0;
            border-radius: 8px;
            border: 1px solid #f1b6c9;
            background: #fff0f6;
            font-size: 15px;
            outline: none;
        }

        .form-container input:focus {
            background: #ffe4ec;
            border-color: #e58aad;
        }

        /* Simpan Button */
        .btn-submit {
            padding: 10px 22px;
            background: #ff8db7;
            color: white !important;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15px;
            box-shadow: 0px 2px 5px rgba(255, 105, 135, 0.4);
            border: none;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #ff77a3;
        }

        /* Link Kembali */
        .btn-back {
            margin-left: 10px;
            padding: 10px 20px;
            background: #c084bc;
            color: white !important;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15px;
        }

        .btn-back:hover {
            opacity: 0.85;
        }

        /* Background baby pink */
        body {
            background: #fdeef4 !important;
        }
    </style>

</head>
<body>



<div class="form-container">
    <h3>Tambah Buku Baru</h3>

    <form name="formBuku" action="proses_simpan.php" method="POST" onsubmit="return validasiFormBuku();">

        <label>Judul</label>
        <input type="text" name="judul" required>

        <label>Penulis</label>
        <input type="text" name="penulis" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit" required>

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit" required>

        <button type="submit" class="btn-submit">Simpan</button>
        <a href="index.php" class="btn-back">Kembali</a>
        <a href="lihat_buku.php" class="btn-back">Kembali ke Daftar Buku</a>
    </form>
</div>

<script src="validasi_buku.js"></script>
</body>
</html>
