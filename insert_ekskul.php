<?php
include "koneksi.php";
session_start();

if ($_SESSION['level'] != "admin") {
    die("Akses ditolak");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $ekskul = $_POST['ekskul'];
    $alasan = $_POST['alasan'];

    $stmt = $conn->prepare("INSERT INTO tb_ekskul (nama_siswa, kelas, ekskul, alasan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama_siswa, $kelas, $ekskul, $alasan);

    if ($stmt->execute()) {
        header("Location: admin.php?pesan=berhasil_tambah");
    } else {
        echo "Gagal: " . $stmt->error;
    }
}
?>
