<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$nama = $_SESSION['nama'];

// AMBIL JADWAL DOSEN DARI DATABASE
$query = mysqli_query($koneksi, "
    SELECT jd.*, u.nama AS nama_dosen
    FROM jadwal_dosen jd
    JOIN user u ON jd.dosen_id = u.id
    WHERE u.role = 'dosen'
    ORDER BY u.nama, jd.hari, jd.jam_mulai
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jadwal Dosen</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}
.card {
    border-radius: 15px;
}
.badge-kosong {
    background-color: #28a745;
}
.badge-terisi {
    background-color: #dc3545;
}
</style>
</head>
<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="list.php" class="btn btn-outline-secondary btn-sm mb-2">
                ← Kembali ke Dashboard
            </a>
            <h4 class="mt-2">Jadwal Dosen</h4>
        </div>
        <div>
            Halo, <b><?= $nama ?></b> |
            <a href="../logout.php" class="text-danger">Logout</a>
        </div>
    </div>

    <!-- CARD -->
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Dosen</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $row['nama_dosen'] ?></td>
                            <td><?= $row['hari'] ?></td>
                            <td><?= $row['jam_mulai'] ?> - <?= $row['jam_selesai'] ?></td>
                            <td>
                                <?php if($row['status'] == 'Kosong'): ?>
                                    <span class="badge badge-kosong">Kosong</span>
                                <?php else: ?>
                                    <span class="badge badge-terisi">Terisi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">Belum ada jadwal dosen</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
