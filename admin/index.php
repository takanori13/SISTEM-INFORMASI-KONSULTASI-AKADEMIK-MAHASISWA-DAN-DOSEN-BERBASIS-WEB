<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM user ORDER BY role, nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Manajemen User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', sans-serif;
}

/* Card */
.card {
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Badge role */
.badge-admin { background: #dc2626; }
.badge-dosen { background: #2563eb; }
.badge-mahasiswa { background: #16a34a; }

/* Table */
.table thead {
    background: #1e293b;
    color: #fff;
}

.table td, .table th {
    vertical-align: middle;
    text-align: center;
}

/* Button hover */
.btn {
    font-weight: 600;
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="header mb-3">
        <h3>Manajemen User</h3>
        <a href="../logout.php" class="btn btn-sm btn-outline-danger">
            Logout
        </a>
    </div>

    <!-- CARD -->
    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <span class="fw-semibold text-secondary">
                    Daftar seluruh pengguna sistem
                </span>
                <a href="tambah.php" class="btn btn-success btn-sm">
                    + Tambah User
                </a>
            </div>

            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Username</th>
                        <th>Nama</th>
                        <th width="140">Role</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($u = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $u['username'] ?></td>
                        <td><?= $u['nama'] ?></td>
                        <td>
                            <?php if($u['role'] == 'admin'): ?>
                                <span class="badge badge-admin">Admin</span>
                            <?php elseif($u['role'] == 'dosen'): ?>
                                <span class="badge badge-dosen">Dosen</span>
                            <?php else: ?>
                                <span class="badge badge-mahasiswa">Mahasiswa</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $u['id'] ?>" 
                               class="btn btn-warning btn-sm">
                               Edit
                            </a>
                            <a href="hapus.php?id=<?= $u['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus user ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
