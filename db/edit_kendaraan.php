<?php
// Proses edit kendaraan (dipanggil dari kendaraan.php)
// Pengisian form diperiksa oleh browser (atribut HTML5: required, min, max, maxlength)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];

$id = (int) $_POST['id'];
$nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
$jenis = mysqli_real_escape_string($koneksi, $_POST['jenis']);
$plat = mysqli_real_escape_string($koneksi, trim($_POST['plat']));
$tahun = (int) $_POST['tahun'];

// Hanya kendaraan milik pengguna ini yang bisa diedit
mysqli_query($koneksi, "UPDATE kendaraan SET no_polisi = '$plat', merk = '$nama',
    tipe = '$jenis', tahun = $tahun WHERE id_kendaraan = $id AND id_pengguna = $id_pengguna");
$_SESSION['flash'] = array('success', 'Data kendaraan berhasil diperbarui.');
header("Location: ../user/kendaraan.php");
exit;
?>
