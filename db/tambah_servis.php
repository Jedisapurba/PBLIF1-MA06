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
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../user/servis.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];

$id_k = (int) $_POST['kendaraan'];
$id_j = (int) $_POST['jenis'];
$tanggal = $_POST['tanggal'];
$km = (int) $_POST['km'];
$bengkel = trim($_POST['bengkel']);
$biaya = $_POST['biaya'];
$catatan = trim($_POST['catatan']);

// INSERT ... SELECT: baris hanya dibuat jika kendaraan tersebut milik pengguna ini
try {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO servis (id_kendaraan, id_jenis, tanggal, kilometer, bengkel, biaya, catatan)
        SELECT id_kendaraan, ?, ?, ?, ?, ?, ? FROM kendaraan WHERE id_kendaraan = ? AND id_pengguna = ?");
    mysqli_stmt_bind_param($stmt, "isisssii", $id_j, $tanggal, $km, $bengkel, $biaya, $catatan, $id_k, $id_pengguna);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['flash'] = array('success', 'Data servis berhasil ditambahkan.');
    } else {
        $_SESSION['flash'] = array('danger', 'Kendaraan tidak ditemukan.');
    }
} catch (mysqli_sql_exception $e) {
    $_SESSION['flash'] = array('danger', 'Data gagal disimpan. Silakan coba lagi.');
}
header("Location: ../user/servis.php");
exit;
?>
