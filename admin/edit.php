<?php
session_start();
include "../koneksi.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$user = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM user WHERE id='$id'")
);

if (isset($_POST['update'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);

    // 🔐 JIKA PASSWORD DIISI → HASH SHA256
    if (!empty($_POST['password'])) {
        $password = hash('sha256', $_POST['password']);

        mysqli_query($koneksi, "
            UPDATE user SET 
                username='$username',
                nama='$nama',
                role='$role',
                password='$password'
            WHERE id='$id'
        ");
    } 
    // 🔄 JIKA PASSWORD KOSONG → TIDAK DIUBAH
    else {
        mysqli_query($koneksi, "
            UPDATE user SET 
                username='$username',
                nama='$nama',
                role='$role'
            WHERE id='$id'
        ");
    }

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

.card {
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

.page-title {
    font-weight: 600;
}

.form-text {
    font-size: 13px;
    color: #6c757d;
}
</style>
</head>

<body>

<div class="container mt-5" style="max-width: 600px;">

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="page-title">Edit User</h4>
                <a href="index.php" class="btn btn-sm btn-outline-secondary">
                    ← Kembali
                </a>
            </div>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        value="<?= htmlspecialchars($user['username']) ?>" 
                        class="form-control" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input 
                        type="text" 
                        name="nama" 
                        value="<?= htmlspecialchars($user['nama']) ?>" 
                        class="form-control" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Password Baru
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-control"
                    >
                    <div class="form-text">
                        Kosongkan jika tidak ingin mengubah password
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="mahasiswa" <?= $user['role']=='mahasiswa'?'selected':'' ?>>
                            Mahasiswa
                        </option>
                        <option value="dosen" <?= $user['role']=='dosen'?'selected':'' ?>>
                            Dosen
                        </option>
                        <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>
                            Admin
                        </option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="submit" name="update" class="btn btn-primary">
                        Update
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
