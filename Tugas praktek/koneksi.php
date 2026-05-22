<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "db_modul16";
$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>