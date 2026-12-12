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
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../user/kendaraan.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];

$nama = trim($_POST['nama']);
$jenis = $_POST['jenis'];
$plat = trim($_POST['plat']);
$tahun = (int) $_POST['tahun'];

try {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO kendaraan (id_pengguna, no_polisi, merk, tipe, tahun) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isssi", $id_pengguna, $plat, $nama, $jenis, $tahun);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash'] = array('success', 'Data kendaraan berhasil ditambahkan.');
} catch (mysqli_sql_exception $e) {
    $_SESSION['flash'] = array('danger', 'Data gagal disimpan. No. polisi mungkin sudah terdaftar.');
}
header("Location: ../user/kendaraan.php");
exit;
?>
