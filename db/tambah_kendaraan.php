<?php
// Proses tambah kendaraan (dipanggil dari kendaraan.php)
// Pengisian form diperiksa oleh browser (atribut HTML5: required, min, max, maxlength)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];

$nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
$jenis = mysqli_real_escape_string($koneksi, $_POST['jenis']);
$plat = mysqli_real_escape_string($koneksi, trim($_POST['plat']));
$tahun = (int) $_POST['tahun'];

mysqli_query($koneksi, "INSERT INTO kendaraan (id_pengguna, no_polisi, merk, tipe, tahun)
    VALUES ($id_pengguna, '$plat', '$nama', '$jenis', $tahun)");
$_SESSION['flash'] = array('success', 'Data kendaraan berhasil ditambahkan.');
header("Location: ../user/kendaraan.php");
exit;
?>
