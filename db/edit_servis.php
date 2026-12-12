<?php
// Proses edit servis kendaraan (dipanggil dari servis.php)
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

$id = (int) $_POST['id'];
$id_k = (int) $_POST['kendaraan'];
$id_j = (int) $_POST['jenis'];
$tanggal = $_POST['tanggal'];
$km = (int) $_POST['km'];
$bengkel = trim($_POST['bengkel']);
$biaya = $_POST['biaya'];
$catatan = trim($_POST['catatan']);

// Servis lama dan kendaraan tujuan sama-sama harus milik pengguna ini
try {
    $stmt = mysqli_prepare($koneksi, "UPDATE servis s
        JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
        JOIN kendaraan k2 ON k2.id_kendaraan = ? AND k2.id_pengguna = ?
        SET s.id_kendaraan = k2.id_kendaraan, s.id_jenis = ?, s.tanggal = ?, s.kilometer = ?, s.bengkel = ?, s.biaya = ?, s.catatan = ?
        WHERE s.id_servis = ? AND k.id_pengguna = ?");
    mysqli_stmt_bind_param($stmt, "iiisisssii", $id_k, $id_pengguna, $id_j, $tanggal, $km, $bengkel, $biaya, $catatan, $id, $id_pengguna);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash'] = array('success', 'Data servis berhasil diperbarui.');
} catch (mysqli_sql_exception $e) {
    $_SESSION['flash'] = array('danger', 'Data gagal disimpan. Silakan coba lagi.');
}
header("Location: ../user/servis.php");
exit;
?>
