<?php
// Proses hapus jenis servis (dipanggil dari jenis-servis.php)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

$query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM servis WHERE id_jenis = $id");
$dipakai = mysqli_fetch_assoc($query)['total'];

if ($dipakai > 0) {
    $_SESSION['flash'] = array('danger', 'Jenis servis tidak dapat dihapus karena sudah dipakai pada data servis.');
} else {
    mysqli_query($koneksi, "DELETE FROM jenis_servis WHERE id_jenis = $id");
    $_SESSION['flash'] = array('success', 'Jenis servis berhasil dihapus.');
}
header("Location: ../user/jenis-servis.php");
exit;
?>
