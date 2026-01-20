<?php
session_start();
include "../koneksi.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

// optional: cegah hapus diri sendiri
if ($id == $_SESSION['user_id']) {
    header("Location: index.php");
    exit;
}

mysqli_query($koneksi, "DELETE FROM user WHERE id='$id'");
header("Location: index.php");
