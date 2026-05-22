<?php

include "koneksi.php";

if (isset($_POST["submit"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $level = "user";

    $cek = $conn->prepare("SELECT * FROM tb_user WHERE username = ?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        header("Location: register.php?pesan=duplikat");
        exit();
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO tb_user(username,password,level) VALUES(?,?,?)");
        $stmt->bind_param("sss", $username, $hash, $level);
        if ($stmt->execute()) {
            header("Location: login.php?pesan=berhasil_reg");
            exit();
        } else {
            header("Location: register.php?pesan=error");
            exit();
        }
    }
}
?>
