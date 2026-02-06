<?php
$host = "localhost";
$user = "ti2q9997_raja";
$pass = "?U7SiI8&Tpuni3&(";
$db   = "ti2q9997_pantaigemi";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
