<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../login.php");
    exit;
}

$dosen_id   = $_SESSION['user_id'];
$nama_dosen = $_SESSION['nama'];

$filter_mahasiswa = "";

if (!empty($_GET['mahasiswa_id'])) {
    $mid = $_GET['mahasiswa_id'];
    $filter_mahasiswa = "AND jk.mahasiswa_id = '$mid'";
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
<html>
<head>
<meta charset="UTF-8">
<title>Cetak Laporan</title>
<style>
body { font-family: Arial; }
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #000; padding: 6px; text-align: center; }
</style>
</head>

<body onload="window.print()">

<h2 style="text-align:center;">LAPORAN KONSULTASI DOSEN</h2>
<p style="text-align:center;"><b>Nama Dosen :</b> <?= $nama_dosen ?></p>

<table>
<tr>
    <th>No</th>
    <th>Mahasiswa</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Keperluan</th>
    <th>Status</th>
</tr>

<?php $no=1; while($d = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['mahasiswa_nama'] ?></td>
    <td><?= $d['tanggal'] ?></td>
    <td><?= $d['jam_mulai'] ?> - <?= $d['jam_selesai'] ?></td>
    <td><?= $d['keperluan'] ?></td>
    <td><?= $d['status'] ?></td>
</tr>
<?php endwhile; ?>
</table>

<br>
<b>Total Konsultasi : <?= $total ?> Kali</b>

</body>
</html>
