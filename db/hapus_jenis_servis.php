<?php
// Proses hapus jenis servis (dipanggil dari jenis-servis.php)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../user/jenis-servis.php");
    exit;
}
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Jenis servis yang sudah dipakai data servis tidak boleh dihapus
$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM servis WHERE id_jenis = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$dipakai = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

if ($dipakai > 0) {
    $_SESSION['flash'] = array('danger', 'Jenis servis tidak dapat dihapus karena sudah dipakai pada data servis.');
} else {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM jenis_servis WHERE id_jenis = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash'] = array('success', 'Jenis servis berhasil dihapus.');
}
header("Location: ../user/jenis-servis.php");
exit;
?>
