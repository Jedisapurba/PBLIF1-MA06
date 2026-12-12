<?php
// Proses edit jenis servis (dipanggil dari jenis-servis.php)
// Pengisian form diperiksa oleh browser (atribut HTML5: required, min, max, maxlength)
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

$id = (int) $_POST['id'];
$nama = trim($_POST['nama']);
$ket = trim($_POST['ket']);
// Interval yang dikosongkan disimpan sebagai NULL
$km = $_POST['km'] == "" ? null : (int) $_POST['km'];
$bulan = $_POST['bulan'] == "" ? null : (int) $_POST['bulan'];

try {
    $stmt = mysqli_prepare($koneksi, "UPDATE jenis_servis SET nama_servis = ?, interval_km = ?, interval_bulan = ?, keterangan = ? WHERE id_jenis = ?");
    mysqli_stmt_bind_param($stmt, "siisi", $nama, $km, $bulan, $ket, $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['flash'] = array('success', 'Jenis servis berhasil diperbarui.');
} catch (mysqli_sql_exception $e) {
    $_SESSION['flash'] = array('danger', 'Data gagal disimpan. Silakan coba lagi.');
}
header("Location: ../user/jenis-servis.php");
exit;
?>
