<?php
session_start();
include "koneksi.php";

$user = $_POST['user'];
$pw   = $_POST['pw'];

$query = mysqli_query($conn, "SELECT * FROM admin WHERE user='$user' AND pw='$pw'");
$cek = mysqli_num_rows($query);

if ($cek > 0) {
    $_SESSION['login'] = true;
    $_SESSION['user'] = $user;

    header("Location: admin.php");
    exit;
} else {
    echo "<script>
        alert('Username atau Password salah!');
        window.location='login.php';
    </script>";
}
?>
