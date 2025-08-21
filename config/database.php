<?php
// config/database.php
// Koneksi database menggunakan mysqli, mengembalikan $conn
$servername = "localhost"; // atau 127.0.0.1
$username   = "root";
$password   = "";
$database   = "bersahaja_app";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_errno) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
// Pastikan UTF-8 mb4
if (!$conn->set_charset("utf8mb4")) {
    die("Gagal set charset utf8mb4: " . $conn->error);
}
return $conn;
