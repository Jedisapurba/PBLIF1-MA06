<?php
// Proses edit jenis servis (dipanggil dari jenis-servis.php)
// Pengisian form diperiksa oleh browser (atribut HTML5: required, min, max, maxlength)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}

$id = (int) $_POST['id'];
$nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
$ket = mysqli_real_escape_string($koneksi, trim($_POST['ket']));
$km = $_POST['km'] == "" ? null : (int) $_POST['km'];
$bulan = $_POST['bulan'] == "" ? null : (int) $_POST['bulan'];

$interval_km = $km === null ? 'NULL' : (string) $km;
$interval_bulan = $bulan === null ? 'NULL' : (string) $bulan;
mysqli_query($koneksi, "UPDATE jenis_servis SET nama_servis = '$nama',
    interval_km = $interval_km, interval_bulan = $interval_bulan,
    keterangan = '$ket' WHERE id_jenis = $id");
$_SESSION['flash'] = array('success', 'Jenis servis berhasil diperbarui.');
header("Location: ../user/jenis-servis.php");
exit;
?>
