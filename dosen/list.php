<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../login.php");
    exit;
}

$dosen_id = $_SESSION['user_id'];
$nama     = $_SESSION['nama'];

$data = mysqli_query($koneksi, "
    SELECT jk.*, u.nama AS mahasiswa_nama 
    FROM jadwal_konsultasi jk
    JOIN user u ON jk.mahasiswa_id = u.id
    WHERE jk.dosen_id = '$dosen_id'
    ORDER BY tanggal ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Dosen</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 30px;
}

/* Card */
.container {
    background: #fff;
    padding: 25px 30px;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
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

.logout {
    text-decoration: none;
    font-weight: 600;
    color: #ef4444;
}

/* Action buttons */
.action-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.btn {
    padding: 12px 22px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 10px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: .3s;
}

/* Primary */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    color: #fff;
    box-shadow: 0 6px 15px rgba(37,99,235,.3);
}
.btn-primary:hover { transform: translateY(-2px); }

/* Warning */
.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    box-shadow: 0 6px 15px rgba(245,158,11,.35);
}
.btn-warning:hover { transform: translateY(-2px); }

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
}

td {
    padding: 12px;
    font-size: 14px;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
}

tr:hover { background: #f8fafc; }

/* Status badge */
.badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.pending { background: #fef3c7; color: #92400e; }
.approved { background: #dcfce7; color: #166534; }
.rejected { background: #fee2e2; color: #991b1b; }

/* Action link */
.action-link {
    color: #2563eb;
    font-weight: 600;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Halo, <?= $nama ?> <small>(Dosen)</small></h2>
        <a href="../logout.php" class="logout">Logout</a>
    </div>

    <div class="action-buttons">
        <a href="jadwal_dosen.php" class="btn btn-primary">
            📅 Kelola Jadwal
        </a>
        <a href="riwayat_konsultasi.php" class="btn btn-warning">
            📄 Bukti Konsultasi Mahasiswa
        </a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Mahasiswa</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Keperluan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $d['id'] ?></td>
            <td><?= $d['mahasiswa_nama'] ?></td>
            <td><?= $d['tanggal'] ?></td>
            <td><?= $d['jam_mulai'] ?> - <?= $d['jam_selesai'] ?></td>
            <td><?= $d['keperluan'] ?></td>
            <td>
                <span class="badge 
                    <?= strtolower($d['status']) ?>">
                    <?= $d['status'] ?>
                </span>
            </td>
            <td>
                <?php if($d['status'] == 'Pending'): ?>
                    <a href="edit_status.php?id=<?= $d['id'] ?>" class="action-link">
                        Approve / Reject
                    </a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

</div>

</body>
</html>
