<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../login.php");
    exit;
}

$dosen_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

$data = mysqli_query($koneksi, "
    SELECT * FROM jadwal_dosen
    WHERE dosen_id = '$dosen_id'
    ORDER BY hari, jam_mulai
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jadwal Konsultasi Dosen</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

/* Card */
.card {
    border-radius: 14px;
    border: none;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

/* Header */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.page-header h4 {
    margin: 5px 0 0;
    font-weight: 700;
    color: #1e293b;
}

/* Tombol custom (sinkron) */
.btn-primary-custom {
    background: linear-gradient(135deg, #2563eb, #1e40af);
    color: #fff;
    border: none;
    font-weight: 600;
}
.btn-primary-custom:hover {
    transform: translateY(-2px);
    color: #fff;
}

.btn-warning-custom {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    border: none;
    font-weight: 600;
}

.btn-secondary-custom {
    background: #e2e8f0;
    font-weight: 600;
}

/* Table */
.table thead {
    background: #1e293b;
    color: #fff;
}

.table td, .table th {
    vertical-align: middle;
}

/* Badge status */
.badge-kosong {
    background: #dcfce7;
    color: #166534;
}

.badge-terisi {
    background: #fee2e2;
    color: #991b1b;
}
</style>
</head>

<body>

<div class="container mt-4">

    <!-- HEADER -->
    <div class="page-header">
        <div>
            <a href="list.php" class="btn btn-sm btn-secondary-custom">
                ← Kembali
            </a>
            <h4>Jadwal Konsultasi Saya</h4>
        </div>
        <div>
            Halo, <b><?= $nama ?></b> |
            <a href="../logout.php" class="text-danger fw-semibold">Logout</a>
        </div>
    </div>

    <!-- FORM INPUT -->
    <div class="card mb-4">
        <div class="card-body">
            <h6 class="mb-3 fw-bold">Tambah Jadwal Konsultasi</h6>
            <form method="POST" action="proses_jadwal.php" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Hari</label>
                    <select name="hari" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option>Senin</option>
                        <option>Selasa</option>
                        <option>Rabu</option>
                        <option>Kamis</option>
                        <option>Jumat</option>
                        <option>Sabtu</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary-custom w-100">
                        + Tambah Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- LIST JADWAL -->
    <div class="card">
        <div class="card-body">
            <h6 class="mb-3 fw-bold">Daftar Jadwal Konsultasi</h6>

            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(mysqli_num_rows($data) == 0): ?>
                    <tr>
                        <td colspan="4">Belum ada jadwal</td>
                    </tr>
                <?php else: ?>
                <?php while($d = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $d['hari'] ?></td>
                        <td><?= $d['jam_mulai'] ?> - <?= $d['jam_selesai'] ?></td>
                        <td>
                            <?php if($d['status'] == 'Kosong'): ?>
                                <span class="badge badge-kosong">Kosong</span>
                            <?php else: ?>
                                <span class="badge badge-terisi">Terisi</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="hapus_jadwal.php?id=<?= $d['id'] ?>"
                               onclick="return confirm('Hapus jadwal ini?')"
                               class="btn btn-sm btn-danger">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
