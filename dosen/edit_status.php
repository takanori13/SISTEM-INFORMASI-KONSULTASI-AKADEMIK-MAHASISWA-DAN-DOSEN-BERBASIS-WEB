<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$dosen_id = $_SESSION['user_id'];

// Ambil data jadwal
$q = mysqli_query($koneksi, "
    SELECT jk.*, u.nama AS mahasiswa_nama 
    FROM jadwal_konsultasi jk
    JOIN user u ON jk.mahasiswa_id = u.id
    WHERE jk.id='$id' AND jk.dosen_id='$dosen_id'
");
$data = mysqli_fetch_assoc($q);

if (!$data || $data['status'] != 'Pending') {
    echo "Data tidak bisa diubah!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Approve / Reject Konsultasi</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Approve / Reject Konsultasi | <a href="list.php">Kembali</a></h2>

<form method="POST" action="../proses.php?aksi=edit&id=<?= $id ?>">
    <p>Mahasiswa: <?= $data['mahasiswa_nama'] ?></p>
    <p>Tanggal: <?= $data['tanggal'] ?></p>
    <p>Jam: <?= $data['jam_mulai'] ?> - <?= $data['jam_selesai'] ?></p>
    <p>Keperluan: <?= $data['keperluan'] ?></p>

    <label>Status</label>
    <select name="status" required>
        <option value="Approved">Approved</option>
        <option value="Rejected">Rejected</option>
    </select>
    <button type="submit">Simpan</button>
</form>
</body>
</html>
