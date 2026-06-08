<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang</h2>
    <p>Kamu login sebagai: <?php echo $_SESSION['email']; ?></p>

    <a href="logout.php">Logout</a>
</body>
</html>