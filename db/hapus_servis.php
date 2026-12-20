<?php
// Proses hapus servis kendaraan (dipanggil dari servis.php)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Hanya servis milik kendaraan pengguna ini yang bisa dihapus
$query = mysqli_query($koneksi, "DELETE s FROM servis s
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
    WHERE s.id_servis = $id AND k.id_pengguna = $id_pengguna");

if (mysqli_affected_rows($koneksi) > 0) {
    $_SESSION['flash'] = array('success', 'Data servis berhasil dihapus.');
} else {
    $_SESSION['flash'] = array('danger', 'Data servis tidak ditemukan.');
}
header("Location: ../user/servis.php");
exit;
?>
