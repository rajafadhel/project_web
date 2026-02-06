<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h2>Selamat Datang, <?php echo $_SESSION['user']; ?></h2>
    <a href="admin.php">Logout</a>
</body>
</html>
