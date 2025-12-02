<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $koneksi->query("SELECT * FROM users WHERE username='$username'");
    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login PMC</title>
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: url('img/Blackwater.jpg') center/cover no-repeat;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.login-box {
    background: rgba(0,0,0,0.85);
    padding: 40px;
    border-radius: 12px;
    width: 400px; /* Lebar form lebih besar */
    box-shadow: 0 0 20px rgba(0,0,0,0.7);
}
.login-box h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #fff;
}
.login-box input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 6px;
    border: none;
}
.login-box button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border:none;
    border-radius:6px;
    background:#00c853;
    color:#fff;
    font-size:16px;
    cursor:pointer;
}
.login-box .register {
    text-align:center;
    margin-top:15px;
    color:#fff;
}
.login-box .register a {
    color:#00c853;
    text-decoration:none;
    font-weight:bold;
}
.error { color:red; text-align:center; }
</style>
</head>
<body>
<div class="login-box">
    <h2>Login PMC</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <div class="register">
        Belum punya akun? <a href="register.php">Register</a>
    </div>
</div>
</body>
</html>