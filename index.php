<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] == 'mahasiswa') {
    header("Location: mahasiswa/list.php");
    exit;

} elseif ($_SESSION['role'] == 'dosen') {
    header("Location: dosen/list.php");
    exit;

} elseif ($_SESSION['role'] == 'admin') {
    header("Location: admin/index.php");
    exit;

} else {
    echo "Role tidak dikenal!";
    exit;
}
