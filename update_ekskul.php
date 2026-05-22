<?php
include "koneksi.php";
session_start();

if ($_SESSION['level'] != "admin") {
    die("Akses ditolak");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $ekskul = $_POST['ekskul'];
    $alasan = $_POST['alasan'];

    $stmt = $conn->prepare("UPDATE tb_ekskul SET nama_siswa=?, kelas=?, ekskul=?, alasan=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama_siswa, $kelas, $ekskul, $alasan, $id);

    if ($stmt->execute()) {
        header("Location: admin.php?pesan=berhasil_update");
    } else {
        echo "Gagal: " . $stmt->error;
    }
}
?>
