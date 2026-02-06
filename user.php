<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kepengurusan</title>

    <!-- BOOTSTRAP 3 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body>

<nav class="navbar navbar-inverse">
    <div class="container">
        <div class="navbar-header">
            <span class="navbar-brand">Kepengurusan Pantai Gemi</span>
        </div>
    </div>
</nav>

<div class="container">
    <h3 class="text-center">Daftar Kepengurusan Pantai Gemi</h3>
    <br>

    <table class="table table-bordered table-striped">
        <thead>
            <tr class="info">
                <th>ID</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Tanggal Masuk</th>
            </tr>
        </thead>

        <tbody>
            <?php
           $query = mysqli_query($koneksi, "SELECT * FROM kepengurusan");

            while($row = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['jabatan']; ?></td>
                <td><?= $row['no_hp']; ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['tanggal_masuk']; ?></td>
            </tr>
            <?php } ?>
        </tbody>

    </table>
</div>

</body>
</html>