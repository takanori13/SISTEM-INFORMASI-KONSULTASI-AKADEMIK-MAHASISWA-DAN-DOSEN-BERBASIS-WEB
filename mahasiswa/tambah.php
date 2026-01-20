<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama    = $_SESSION['nama'];

// Ambil daftar dosen
$dosen = mysqli_query($koneksi, "SELECT * FROM user WHERE role='dosen'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ajukan Konsultasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
}

/* Card utama */
.container-card {
    background: #ffffff;
    padding: 25px 30px;
    border-radius: 14px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
    margin-top: 30px;
    max-width: 700px;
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

/* Button */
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

.btn-secondary-custom {
    background: #e2e8f0;
    font-weight: 600;
}

/* Form */
label {
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}

textarea {
    resize: none;
}
</style>
</head>

<body>

<div class="container container-card">

    <!-- HEADER -->
    <div class="header">
        <h2>Ajukan Konsultasi</h2>
        <a href="list.php" class="btn btn-sm btn-secondary-custom">
            ← Kembali
        </a>
    </div>

    <!-- FORM -->
    <form method="POST" action="../proses.php?aksi=tambah">

        <input type="hidden" name="mahasiswa_id" value="<?= $user_id ?>">

        <div class="mb-3">
            <label>Dosen Pembimbing</label>
            <select name="dosen_id" class="form-control" required>
                <option value="">-- Pilih Dosen --</option>
                <?php while($d = mysqli_fetch_assoc($dosen)): ?>
                    <option value="<?= $d['id'] ?>">
                        <?= $d['nama'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="col-md-3 mb-3">
                <label>Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control" required>
            </div>
            <div class="col-md-3 mb-3">
                <label>Jam Selesai</label>
                <input type="time" name="jam_selesai" class="form-control" required>
            </div>
        </div>

        <div class="mb-4">
            <label>Keperluan Konsultasi</label>
            <textarea name="keperluan" rows="4" class="form-control"
                      placeholder="Tuliskan keperluan konsultasi Anda..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary-custom w-100">
            💾 Simpan Pengajuan
        </button>

    </form>

</div>

</body>
</html>
