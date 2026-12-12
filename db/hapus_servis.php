<?php
// Proses hapus servis kendaraan (dipanggil dari servis.php)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../user/servis.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Hanya servis milik kendaraan pengguna ini yang bisa dihapus
$stmt = mysqli_prepare($koneksi, "DELETE s FROM servis s JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan WHERE s.id_servis = ? AND k.id_pengguna = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $id_pengguna);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    $_SESSION['flash'] = array('success', 'Data servis berhasil dihapus.');
} else {
    $_SESSION['flash'] = array('danger', 'Data servis tidak ditemukan.');
}
header("Location: ../user/servis.php");
exit;
?>
