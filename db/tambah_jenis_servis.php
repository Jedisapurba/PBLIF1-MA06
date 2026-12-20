<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
$ket = mysqli_real_escape_string($koneksi, trim($_POST['ket']));
// Interval yang dikosongkan disimpan sebagai NULL
$km = $_POST['km'] == "" ? null : (int) $_POST['km'];
$bulan = $_POST['bulan'] == "" ? null : (int) $_POST['bulan'];

$interval_km = $km === null ? 'NULL' : (string) $km;
$interval_bulan = $bulan === null ? 'NULL' : (string) $bulan;
mysqli_query($koneksi, "INSERT INTO jenis_servis (nama_servis, interval_km, interval_bulan, keterangan)
    VALUES ('$nama', $interval_km, $interval_bulan, '$ket')");
$_SESSION['flash'] = array('success', 'Jenis servis berhasil ditambahkan.');
header("Location: ../user/jenis-servis.php");
exit;
?>
