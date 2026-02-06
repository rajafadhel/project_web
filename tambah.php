<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body>

<div class="container">
    <h3>Tambah Anggota</h3>
    <br>

    <form method="POST">

        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Jabatan:</label>
            <input type="text" name="jabatan" class="form-control" required>
        </div>

        <div class="form-group">
            <label>No HP:</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Alamat:</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Masuk:</label>
            <input type="date" name="tanggal_masuk" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="admin.php" class="btn btn-default">Kembali</a>
    </form>

    <?php
    if(isset($_POST['submit'])){
        $nama = $_POST['nama'];
        $jabatan = $_POST['jabatan'];
        $no_hp = $_POST['no_hp'];
        $alamat = $_POST['alamat'];
        $tanggal = $_POST['tanggal_masuk'];

        $save = mysqli_query($conn, "INSERT INTO kepengurusan VALUES ('', '$nama', '$jabatan', '$no_hp', '$alamat', '$tanggal')");

        if($save){
            echo "<script>alert('Data berhasil ditambahkan'); window.location='admin.php';</script>";
        }
    }
    ?>
</div>

</body>
</html>
