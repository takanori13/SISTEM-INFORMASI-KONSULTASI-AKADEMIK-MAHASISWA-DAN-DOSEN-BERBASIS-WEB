<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'mahasiswa') header("Location: mahasiswa/list.php");
    elseif ($_SESSION['role'] == 'dosen') header("Location: dosen/list.php");
    elseif ($_SESSION['role'] == 'admin') header("Location: admin/index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $q = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    $user = mysqli_fetch_assoc($q);

    if ($user && hash('sha256', $password) === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'mahasiswa') header("Location: mahasiswa/list.php");
        elseif ($user['role'] == 'dosen') header("Location: dosen/list.php");
        elseif ($user['role'] == 'admin') header("Location: admin/index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login Sistem Konsultasi</title>
<link rel="stylesheet" href="style.css">
<style>
/* Center login form */
body {
    margin:0;
    padding:0;
    font-family: 'Poppins', sans-serif;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.login-container {
    width: 400px;
    padding: 30px 25px;
    background: #f8f8f8;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.login-container h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #000000;
}

.login-container form {
    max-width: 80%;
}

.login-container input {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.login-container button {
    width: 100%;
    padding: 12px;
    background: #4CAF50;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 10px;
}

.login-container button:hover {
    background: #45a049;
}

.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="login-container">
    <h2>Login Sistem Konsultasi</h2>
    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>
