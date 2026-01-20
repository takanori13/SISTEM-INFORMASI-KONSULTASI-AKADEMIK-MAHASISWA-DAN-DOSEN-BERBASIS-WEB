
<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../login.php");
    exit;
}

$dosen_id = $_SESSION['user_id'];
$hari = $_POST['hari'];
$jam_mulai = $_POST['jam_mulai'];
$jam_selesai = $_POST['jam_selesai'];

mysqli_query($koneksi, "
    INSERT INTO jadwal_dosen (dosen_id, hari, jam_mulai, jam_selesai)
    VALUES ('$dosen_id', '$hari', '$jam_mulai', '$jam_selesai')
");

header("Location: jadwal_dosen.php");
