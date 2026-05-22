<?php
include "koneksi.php";
session_start();

if ($_SESSION['level'] != "admin") {
    die("Akses ditolak");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM tb_ekskul WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: admin.php?pesan=berhasil_hapus");
    } else {
        echo "Gagal: " . $stmt->error;
    }
}
?>
