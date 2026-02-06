<?php
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM kepengurusan WHERE id='$id'");

echo "<script>alert('Data dihapus'); window.location='admin.php';</script>";
?>
