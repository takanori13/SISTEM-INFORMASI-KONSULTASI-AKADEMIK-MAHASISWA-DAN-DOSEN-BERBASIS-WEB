<?php
// koneksi.php
$host = "localhost";
$user = "root";
$pass = ""; // isi sesuai password MySQL-mu
$db   = "uts_konsultasi_role";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
