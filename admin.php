<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Kepengurusan</title>

    <!-- Bootstrap 3 -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-inverse">
    <div class="container">
        <div class="navbar-header">
            <a class="navbar-brand">Admin Kepengurusan</a>
        </div>

        <ul class="nav navbar-nav navbar-right">
            <li>
                <a href="tambah.php" class="btn btn-success navbar-btn">
                    + Tambah Anggota
                </a>
            </li>
            <li>
                <a href="logout.php" class="btn btn-danger navbar-btn"
                   onclick="return confirm('Yakin ingin logout?')">
                    Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- CONTENT -->
<div class="container">
    <h3 class="text-center">Data Kepengurusan Pantai Gemi</h3>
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
                <th width="150">Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $query = mysqli_query($conn, "SELECT * FROM kepengurusan ORDER BY id DESC");

        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['nama']; ?></td>
                <td><?= $row['jabatan']; ?></td>
                <td><?= $row['no_hp']; ?></td>
                <td><?= $row['alamat']; ?></td>
                <td><?= $row['tanggal_masuk']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                        Edit
                    </a>
                    <a href="hapus.php?id=<?= $row['id']; ?>"
                       onclick="return confirm('Yakin mau hapus data ini?')"
                       class="btn btn-danger btn-sm">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php
            }
        } else {
        ?>
            <tr>
                <td colspan="7" class="text-center">
                    Data belum tersedia
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
