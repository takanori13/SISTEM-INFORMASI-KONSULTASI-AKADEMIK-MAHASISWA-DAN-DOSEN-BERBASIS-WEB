<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Ambil data jadwal
$q = mysqli_query($koneksi, "SELECT * FROM jadwal_konsultasi WHERE id='$id' AND mahasiswa_id='$user_id'");
$data = mysqli_fetch_assoc($q);

// Cek jika tidak ada / status sudah Approved/Rejected
if (!$data || $data['status'] != 'Pending') {
    echo "Data tidak bisa diedit!";
    exit;
}

// Ambil daftar dosen
$dosen = mysqli_query($koneksi, "SELECT * FROM user WHERE role='dosen'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Konsultasi</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<h2>Edit Konsultasi | <a href="list.php">Kembali</a></h2>

<form method="POST" action="../proses.php?aksi=edit&id=<?= $id ?>">
    <label>Dosen Pembimbing</label>
    <select name="dosen_id" required>
        <?php while($d = mysqli_fetch_assoc($dosen)): ?>
            <option value="<?= $d['id'] ?>" <?= ($d['id']==$data['dosen_id'])?'selected':'' ?>><?= $d['nama'] ?></option>
        <?php endwhile; ?>
    </select>

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required>

    <label>Jam Mulai</label>
    <input type="time" name="jam_mulai" value="<?= $data['jam_mulai'] ?>" required>

    <label>Jam Selesai</label>
    <input type="time" name="jam_selesai" value="<?= $data['jam_selesai'] ?>" required>

    <label>Keperluan</label>
    <textarea name="keperluan" rows="4"><?= $data['keperluan'] ?></textarea>

    <button type="submit">Update</button>
</form>
</body>
</html>
