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
$id_pengguna = (int) $_SESSION['id_pengguna'];

$id = (int) $_POST['id'];
$id_k = (int) $_POST['kendaraan'];
$id_j = (int) $_POST['jenis'];
$tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
$km = (int) $_POST['km'];
$bengkel = mysqli_real_escape_string($koneksi, trim($_POST['bengkel']));
$biaya = mysqli_real_escape_string($koneksi, $_POST['biaya']);
$catatan = mysqli_real_escape_string($koneksi, trim($_POST['catatan']));

// Servis lama dan kendaraan tujuan sama-sama harus milik pengguna ini
mysqli_query($koneksi, "UPDATE servis s
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
    JOIN kendaraan k2 ON k2.id_kendaraan = $id_k AND k2.id_pengguna = $id_pengguna
    SET s.id_kendaraan = k2.id_kendaraan, s.id_jenis = $id_j, s.tanggal = '$tanggal',
        s.kilometer = $km, s.bengkel = '$bengkel', s.biaya = '$biaya', s.catatan = '$catatan'
    WHERE s.id_servis = $id AND k.id_pengguna = $id_pengguna");
$_SESSION['flash'] = array('success', 'Data servis berhasil diperbarui.');
header("Location: ../user/servis.php");
exit;
?>
