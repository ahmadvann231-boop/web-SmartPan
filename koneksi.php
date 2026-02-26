<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "toko_elpann";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi Gagal: " . $conn->connect_error);
}
?>
