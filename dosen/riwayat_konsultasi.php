<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../login.php");
    exit;
}

$dosen_id   = $_SESSION['user_id'];
$nama_dosen = $_SESSION['nama'];

$list_mahasiswa = mysqli_query($koneksi, "
    SELECT DISTINCT u.id, u.nama
    FROM jadwal_konsultasi jk
    JOIN user u ON jk.mahasiswa_id = u.id
    WHERE jk.dosen_id = '$dosen_id'
      AND u.role = 'mahasiswa'
");

$filter_mahasiswa = "";
$mahasiswa_id = "";

if (!empty($_GET['mahasiswa_id'])) {
    $mahasiswa_id = $_GET['mahasiswa_id'];
    $filter_mahasiswa = "AND jk.mahasiswa_id = '$mahasiswa_id'";
}

$data = mysqli_query($koneksi, "
    SELECT 
        jk.tanggal,
        jk.jam_mulai,
        jk.jam_selesai,
        jk.keperluan,
        jk.status,
        u.nama AS mahasiswa_nama
    FROM jadwal_konsultasi jk
    JOIN user u ON jk.mahasiswa_id = u.id
    WHERE 
        jk.dosen_id = '$dosen_id'
        AND jk.status = 'Approved'
        $filter_mahasiswa
    ORDER BY jk.tanggal ASC
");

$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Konsultasi Dosen</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 30px;
}

/* Card utama */
.container {
    background: #ffffff;
    border-radius: 14px;
    padding: 25px 30px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

/* Header */
.header {
    text-align: center;
    margin-bottom: 25px;
}

.header h2 {
    margin: 0;
    font-size: 24px;
    color: #1e293b;
}

.header p {
    margin-top: 6px;
    color: #475569;
}

/* Top bar */
.top-bar {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 20px;
}

/* Filter */
.filter-box select {
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
}

/* Tombol */
.btn {
    padding: 10px 18px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: 0.3s;
}

/* Sinkron dengan style sebelumnya */
.btn-primary {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    color: #fff;
    box-shadow: 0 6px 15px rgba(37,99,235,.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
}

.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    box-shadow: 0 6px 15px rgba(245,158,11,.35);
}

.btn-warning:hover {
    transform: translateY(-2px);
}

.btn-secondary {
    background: #e2e8f0;
    color: #1e293b;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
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

tr:hover {
    background: #f8fafc;
}

/* Status badge */
.status {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    background: #dcfce7;
    color: #166534;
}

/* Footer info */
.footer-info {
    margin-top: 15px;
    font-weight: 600;
    color: #1e293b;
}
</style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <form method="GET" class="filter-box">
            <select name="mahasiswa_id" onchange="this.form.submit()">
                <option value="">Semua Mahasiswa</option>
                <?php while($m = mysqli_fetch_assoc($list_mahasiswa)): ?>
                    <option value="<?= $m['id']; ?>" <?= ($mahasiswa_id == $m['id']) ? 'selected' : '' ?>>
                        <?= $m['nama']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>

        <div>
            <a href="riwayat_print.php?mahasiswa_id=<?= $mahasiswa_id ?>" target="_blank" class="btn btn-warning">
                🖨 Cetak / PDF
            </a>
            <a href="list.php" class="btn btn-secondary">
                ← Kembali
            </a>
        </div>
    </div>

    <div class="header">
        <h2>LAPORAN KONSULTASI DOSEN</h2>
        <p><b>Nama Dosen :</b> <?= $nama_dosen ?></p>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Mahasiswa</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Keperluan</th>
            <th>Status</th>
        </tr>

        <?php if($total == 0): ?>
        <tr>
            <td colspan="6">Tidak ada data konsultasi</td>
        </tr>
        <?php else: ?>
        <?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['mahasiswa_nama'] ?></td>
            <td><?= $d['tanggal'] ?></td>
            <td><?= $d['jam_mulai'] ?> - <?= $d['jam_selesai'] ?></td>
            <td><?= $d['keperluan'] ?></td>
            <td><span class="status"><?= $d['status'] ?></span></td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>
    </table>

    <div class="footer-info">
        Total Konsultasi : <?= $total ?> Kali
    </div>

</div>

</body>
</html>
