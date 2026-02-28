<?php
include "koneksi.php";

// Kolom ID yang benar adalah id_judul
$query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_judul ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link rel="stylesheet" href="gaya_petugas.css">  
</head>

<body>

<div class="container">
    <h3>DATA SEMUA BUKU</h3>

    <table>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Aksi</th> 
        </tr>

        <?php
        $no = 1;

        if(mysqli_num_rows($query) == 0){
            echo "<tr><td colspan='6'>Belum ada data buku.</td></tr>";
        } else {
            while($row = mysqli_fetch_assoc($query)){
                echo "
                <tr>
                    <td>$no</td>
                    <td>{$row['judul']}</td>
                    <td>{$row['penulis']}</td>
                    <td>{$row['penerbit']}</td>
                    <td>{$row['tahun_terbit']}</td>

                    <td>
                        <a href='edit_buku.php?id_judul={$row['id_judul']}'>Edit</a> | 
                        <a href='hapus_buku.php?id_judul={$row['id_judul']}'
                           onclick=\"return confirm('Yakin ingin menghapus data ini?');\">
                           Hapus
                        </a>
                    </td>
                </tr>";
                $no++;
            }
        }
        ?>
    </table>

    <div class="btn-container">
        <input type="button" value="Tambah Buku" onclick="window.location='tambah_buku.php'">
        <input type="button" value="Kembali" onclick="window.location='index.php'">
    </div>
    </div>

</div>

</body>
</html>
