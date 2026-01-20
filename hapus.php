<?php
session_start();
include "koneksi.php";

$id = $_GET['id'] ?? 0;

if ($_SESSION['role'] == 'mahasiswa') {
    mysqli_query($koneksi, "
        DELETE FROM jadwal_konsultasi
        WHERE id='$id' AND mahasiswa_id='".$_SESSION['user_id']."' AND status='Pending'
    ");
    header("Location: mahasiswa/list.php");
    exit;
}
