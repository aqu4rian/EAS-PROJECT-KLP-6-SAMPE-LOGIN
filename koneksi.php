<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "database_login_user";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>