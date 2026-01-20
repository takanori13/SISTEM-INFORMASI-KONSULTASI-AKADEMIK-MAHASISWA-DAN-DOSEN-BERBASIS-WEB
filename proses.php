<?php
session_start();
include "koneksi.php";

$aksi = $_GET['aksi'] ?? '';

if ($aksi == 'tambah' && $_SESSION['role']=='mahasiswa') {
    $mahasiswa_id = $_POST['mahasiswa_id'];
    $dosen_id     = $_POST['dosen_id'];
    $tanggal      = $_POST['tanggal'];
    $jam_mulai    = $_POST['jam_mulai'];
    $jam_selesai  = $_POST['jam_selesai'];
    $keperluan    = $_POST['keperluan'];

    mysqli_query($koneksi, "
        INSERT INTO jadwal_konsultasi 
        (mahasiswa_id,dosen_id,tanggal,jam_mulai,jam_selesai,keperluan)
        VALUES 
        ('$mahasiswa_id','$dosen_id','$tanggal','$jam_mulai','$jam_selesai','$keperluan')
    ");

    header("Location: mahasiswa/list.php");
    exit;
}

if ($aksi == 'edit') {
    $id = $_GET['id'];

    if ($_SESSION['role'] == 'mahasiswa') {
        $dosen_id     = $_POST['dosen_id'];
        $tanggal      = $_POST['tanggal'];
        $jam_mulai    = $_POST['jam_mulai'];
        $jam_selesai  = $_POST['jam_selesai'];
        $keperluan    = $_POST['keperluan'];

        mysqli_query($koneksi, "
            UPDATE jadwal_konsultasi SET
            dosen_id='$dosen_id',
            tanggal='$tanggal',
            jam_mulai='$jam_mulai',
            jam_selesai='$jam_selesai',
            keperluan='$keperluan'
            WHERE id='$id' AND mahasiswa_id='".$_SESSION['user_id']."'
        ");

        header("Location: mahasiswa/list.php");
        exit;
    }

    if ($_SESSION['role'] == 'dosen') {
        $status = $_POST['status'];

        mysqli_query($koneksi, "
            UPDATE jadwal_konsultasi SET
            status='$status'
            WHERE id='$id' AND dosen_id='".$_SESSION['user_id']."'
        ");

        header("Location: dosen/list.php");
        exit;
    }
}
