<?php
session_start();
include "../koneksi.php";

// Cek role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama    = $_SESSION['nama'];

$data = mysqli_query($koneksi, "
    SELECT jk.*, u.nama AS dosen_nama 
    FROM jadwal_konsultasi jk
    JOIN user u ON jk.dosen_id = u.id
    WHERE jk.mahasiswa_id = '$user_id'
    ORDER BY tanggal ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

/* Container card */
.container-card {
    background: #ffffff;
    padding: 25px 30px;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
    margin-top: 30px;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.header h2 {
    margin: 0;
    font-size: 22px;
    color: #1e293b;
}

/* Tombol */
.action-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.btn-primary-custom {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    color: #fff;
    font-weight: 600;
    border: none;
}

.btn-primary-custom:hover {
    transform: translateY(-2px);
    color: #fff;
}

.btn-success-custom {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    font-weight: 600;
    border: none;
}

.btn-success-custom:hover {
    transform: translateY(-2px);
    color: #fff;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #f1f5f9;
    padding: 12px;
    font-size: 14px;
    color: #334155;
    text-align: center;
}

td {
    padding: 12px;
    font-size: 14px;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
}

tr:hover {
    background: #f8fafc;
}

/* Status badge */
.badge-status {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.pending {
    background: #fef3c7;
    color: #92400e;
}

.approved {
    background: #dcfce7;
    color: #166534;
}

.rejected {
    background: #fee2e2;
    color: #991b1b;
}

/* Action link */
.action-link {
    text-decoration: none;
    font-weight: 600;
    color: #2563eb;
}

.action-link.delete {
    color: #ef4444;
}
</style>
</head>

<body>

<div class="container container-card">

    <!-- HEADER -->
    <div class="header">
        <h2>Halo, <?= $nama ?> <small>(Mahasiswa)</small></h2>
        <a href="../logout.php" class="text-danger fw-semibold">Logout</a>
    </div>

    <!-- ACTION BUTTON -->
    <div class="action-buttons">
        <a href="tambah.php" class="btn btn-success-custom">
            ➕ Ajukan Konsultasi
        </a>
        <a href="jadwal_dosen.php" class="btn btn-primary-custom">
            📅 Lihat Jadwal Dosen
        </a>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Dosen</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Keperluan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php if(mysqli_num_rows($data) == 0): ?>
        <tr>
            <td colspan="7">Belum ada data konsultasi</td>
        </tr>
        <?php else: ?>
        <?php while($d = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $d['id'] ?></td>
            <td><?= $d['dosen_nama'] ?></td>
            <td><?= $d['tanggal'] ?></td>
            <td><?= $d['jam_mulai'] ?> - <?= $d['jam_selesai'] ?></td>
            <td><?= $d['keperluan'] ?></td>
            <td>
                <span class="badge-status <?= strtolower($d['status']) ?>">
                    <?= $d['status'] ?>
                </span>
            </td>
            <td>
                <?php if($d['status'] == 'Pending'): ?>
                    <a href="edit.php?id=<?= $d['id'] ?>" class="action-link">
                        Edit
                    </a> |
                    <a href="../hapus.php?id=<?= $d['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus?')"
                       class="action-link delete">
                        Hapus
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>
    </table>

</div>

</body>
</html>
