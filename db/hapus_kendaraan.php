<?php
// Proses hapus kendaraan (dipanggil dari kendaraan.php)
session_start();
include 'koneksi.php';

// Hanya untuk pengguna yang sudah login dan hanya menerima kiriman form (POST)
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Kendaraan yang sudah punya data servis tidak boleh dihapus
$query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM servis s
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
    WHERE k.id_kendaraan = $id AND k.id_pengguna = $id_pengguna");
$ada_servis = mysqli_fetch_assoc($query)['total'];

if ($ada_servis > 0) {
    $_SESSION['flash'] = array('danger', 'Kendaraan tidak dapat dihapus karena sudah memiliki data servis.');
} else {
    mysqli_query($koneksi, "DELETE FROM kendaraan WHERE id_kendaraan = $id AND id_pengguna = $id_pengguna");
    $_SESSION['flash'] = array('success', 'Data kendaraan berhasil dihapus.');
}
header("Location: ../user/kendaraan.php");
exit;
?>
