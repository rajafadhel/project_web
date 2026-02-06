<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Anggota</title>

    <!-- Bootstrap 3 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-inverse">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand" href="#">Pantai Gemi</a>
        </div>

        <ul class="nav navbar-nav">
             <li class="nav-item"><a href="index.php" class="nav-link">Kegiatan</a></li>
         <li class="nav-item"><a href="http://localhost/tugas/anggota.php" class="nav-link">Daftar anggota</a></li>
        <li class="nav-item"><a href="http://localhost/tugas/login.php" class="nav-link">Admin</a></li>
            <!-- tambahkan menu lain di sini -->
        </ul>
    </div>
</nav>

<!-- CONTENT -->
<div class="container">
    <h3 class="text-center">Daftar Anggota Kepengurusan Pantai Gemi</h3>
    <br>

    <table class="table table-bordered table-striped">
        <thead>
            <tr class="info">
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Tanggal Masuk</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM kepengurusan ORDER BY nama ASC");

        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['jabatan']; ?></td>
                <td><?= $row['no_hp']; ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['tanggal_masuk']; ?></td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="6" class="text-center">
                    Data anggota belum tersedia
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
