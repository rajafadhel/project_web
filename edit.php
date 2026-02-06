<?php include "koneksi.php"; ?>

<?php
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM kepengurusan WHERE id='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>

<body>

<div class="container">
    <h3>Edit Anggota</h3>
    <br>

    <form method="POST">

        <div class="form-group">
            <label>Nama:</label>
            <input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Jabatan:</label>
            <input type="text" name="jabatan" value="<?= $data['jabatan']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
            <label>No HP:</label>
            <input type="text" name="no_hp" value="<?= $data['no_hp']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Alamat:</label>
            <textarea name="alamat" class="form-control"><?= $data['alamat']; ?></textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Masuk:</label>
            <input type="date" name="tanggal_masuk" value="<?= $data['tanggal_masuk']; ?>" class="form-control" required>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="admin.php" class="btn btn-default">Kembali</a>
    </form>

    <?php
    if(isset($_POST['update'])){
        $nama = $_POST['nama'];
        $jabatan = $_POST['jabatan'];
        $no_hp = $_POST['no_hp'];
        $alamat = $_POST['alamat'];
        $tanggal = $_POST['tanggal_masuk'];

        mysqli_query($conn, "UPDATE kepengurusan SET 
            nama='$nama',
            jabatan='$jabatan',
            no_hp='$no_hp',
            alamat='$alamat',
            tanggal_masuk='$tanggal'
            WHERE id='$id'
        ");

        echo "<script>alert('Data berhasil diperbarui'); window.location='admin.php';</script>";
    }
    ?>

</div>

</body>
</html>
