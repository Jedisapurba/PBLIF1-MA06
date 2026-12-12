<?php
// Proses hapus kendaraan (dipanggil dari kendaraan.php)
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
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Kendaraan yang sudah punya data servis tidak boleh dihapus
$stmt = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM servis s JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan WHERE k.id_kendaraan = ? AND k.id_pengguna = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $id_pengguna);
mysqli_stmt_execute($stmt);
$ada_servis = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];

if ($ada_servis > 0) {
    $_SESSION['flash'] = array('danger', 'Kendaraan tidak dapat dihapus karena sudah memiliki data servis.');
} else {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM kendaraan WHERE id_kendaraan = ? AND id_pengguna = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id, $id_pengguna);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash'] = array('success', 'Data kendaraan berhasil dihapus.');
}
header("Location: ../user/kendaraan.php");
exit;
?>
