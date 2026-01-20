<?php
session_start();
include "../koneksi.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);

    // 🔐 HASH PASSWORD SHA256 (SESUAI LOGIN)
    $password = hash('sha256', $_POST['password']);

    mysqli_query($koneksi, "
        INSERT INTO user (username, password, nama, role)
        VALUES ('$username', '$password', '$nama', '$role')
    ");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

/* Card */
.card {
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

/* Title */
.page-title {
    font-weight: 600;
}

/* Button */
.btn {
    font-weight: 600;
}
</style>
</head>

<body>

<div class="container mt-5" style="max-width: 600px;">

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="page-title">Tambah User</h4>
                <a href="index.php" class="btn btn-sm btn-outline-secondary">
                    ← Kembali
                </a>
            </div>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dosen">Dosen</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" name="simpan" class="btn btn-success">
                        Simpan
                    </button>
                    <a href="index.php" class="btn btn-outline-danger">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
