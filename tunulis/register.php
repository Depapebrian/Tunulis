<?php
session_start();
include 'koneksi.php';

$pesan = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Cek username
    $cek = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        $pesan = "Username sudah digunakan!";
    } else {
        $stmt = $koneksi->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed);
        if ($stmt->execute()) {
            $pesan = "Registrasi berhasil!";
        } else {
            $pesan = "Gagal menambah pengguna!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register - Tunulis</title>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, Helvetica, sans-serif;
        background: url('img/Blackwater.jpg') no-repeat center center fixed;
        background-size: cover;
    }

    .container {
        width: 420px;
        background: rgba(0, 0, 0, 0.75);
        padding: 30px;
        border-radius: 12px;
        margin: 120px auto;
        color: white;
        box-shadow: 0 0 20px rgba(0,0,0,0.8);
    }

    .container h2 {
        text-align: center;
        margin-bottom: 25px;
        letter-spacing: 1px;
    }

    .container input {
        width: 100%;
        padding: 14px;
        margin: 12px 0;
        border-radius: 7px;
        border: none;
        outline: none;
        font-size: 16px;
    }

    .btn {
        width: 100%;
        padding: 14px;
        background: #00aaff;
        border: none;
        color: white;
        font-size: 17px;
        border-radius: 7px;
        cursor: pointer;
        transition: 0.3s;
        font-weight: bold;
    }

    .btn:hover {
        background: #0088cc;
    }

    .pesan {
        text-align: center;
        margin-bottom: 10px;
        color: yellow;
        font-weight: bold;
        font-size: 16px;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Register Akun</h2>

    <?php if ($pesan): ?>
        <div class="pesan"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Masukkan Username" required>
        <input type="password" name="password" placeholder="Masukkan Password" required>
        <button type="submit" name="register" class="btn">Daftar</button>
    </form>
</div>

</body>
</html>