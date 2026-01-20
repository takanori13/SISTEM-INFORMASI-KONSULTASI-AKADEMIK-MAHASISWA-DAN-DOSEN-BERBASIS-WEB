<?php
session_start();
include "../koneksi.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'dosen') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$dosen_id = $_SESSION['user_id'];

mysqli_query($koneksi, "
    DELETE FROM jadwal_dosen
    WHERE id='$id' AND dosen_id='$dosen_id'
");

header("Location: jadwal_dosen.php");
