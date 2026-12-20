<?php
// Proses tambah servis kendaraan (dipanggil dari servis.php)
// Pengisian form diperiksa oleh browser (atribut HTML5: required, min, max, maxlength)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];

$id_k = (int) $_POST['kendaraan'];
$id_j = (int) $_POST['jenis'];
$tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
$km = (int) $_POST['km'];
$bengkel = mysqli_real_escape_string($koneksi, trim($_POST['bengkel']));
$biaya = mysqli_real_escape_string($koneksi, $_POST['biaya']);
$catatan = mysqli_real_escape_string($koneksi, trim($_POST['catatan']));

// INSERT ... SELECT: baris hanya dibuat jika kendaraan tersebut milik pengguna ini
mysqli_query($koneksi, "INSERT INTO servis (id_kendaraan, id_jenis, tanggal, kilometer, bengkel, biaya, catatan)
    SELECT id_kendaraan, $id_j, '$tanggal', $km, '$bengkel', '$biaya', '$catatan'
    FROM kendaraan WHERE id_kendaraan = $id_k AND id_pengguna = $id_pengguna");
if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['flash'] = array('success', 'Data servis berhasil ditambahkan.');
} else {
    $_SESSION['flash'] = array('danger', 'Kendaraan tidak ditemukan.');
}
header("Location: ../user/servis.php");
exit;
?>
