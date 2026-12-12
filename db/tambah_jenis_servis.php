<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../user/jenis-servis.php");
    exit;
}

$nama = trim($_POST['nama']);
$ket = trim($_POST['ket']);
// Interval yang dikosongkan disimpan sebagai NULL
$km = $_POST['km'] == "" ? null : (int) $_POST['km'];
$bulan = $_POST['bulan'] == "" ? null : (int) $_POST['bulan'];

try {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO jenis_servis (nama_servis, interval_km, interval_bulan, keterangan) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "siis", $nama, $km, $bulan, $ket);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash'] = array('success', 'Jenis servis berhasil ditambahkan.');
} catch (mysqli_sql_exception $e) {
    $_SESSION['flash'] = array('danger', 'Data gagal disimpan. Silakan coba lagi.');
}
header("Location: ../user/jenis-servis.php");
exit;
?>
