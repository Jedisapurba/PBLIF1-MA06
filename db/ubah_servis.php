<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/servis.php');
    exit;
}

$db = koneksi_database();
$check = $db->prepare(
    'SELECT s.id_servis FROM servis s
     JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
     WHERE s.id_servis = ? AND k.id_pengguna = ?'
);
$check->execute([(int) ($_POST['id'] ?? 0), pengguna_id_login()]);
if (!$check->fetchColumn()) {
    header('Location: ../user/servis.php?status=tidak_ditemukan');
    exit;
}

$kendaraan = $db->prepare('SELECT COUNT(*) FROM kendaraan WHERE id_kendaraan = ? AND id_pengguna = ?');
$kendaraan->execute([(int) ($_POST['kendaraan'] ?? 0), pengguna_id_login()]);
$jenis = $db->prepare('SELECT COUNT(*) FROM jenis_servis WHERE id_jenis = ?');
$jenis->execute([(int) ($_POST['jenis'] ?? 0)]);
if (!(int) $kendaraan->fetchColumn() || !(int) $jenis->fetchColumn()) {
    header('Location: ../user/servis.php?status=tidak_ditemukan');
    exit;
}

$query = $db->prepare(
    'UPDATE servis s
     JOIN kendaraan pemilik ON pemilik.id_kendaraan = s.id_kendaraan
     SET s.id_kendaraan = ?, s.id_jenis = ?, s.tanggal = ?,
         s.kilometer = ?, s.bengkel = ?, s.biaya = ?, s.catatan = ?
     WHERE s.id_servis = ? AND pemilik.id_pengguna = ?'
);
$query->execute([
    (int) ($_POST['kendaraan'] ?? 0),
    (int) ($_POST['jenis'] ?? 0),
    (string) ($_POST['tanggal'] ?? ''),
    (int) ($_POST['km'] ?? 0),
    trim((string) ($_POST['bengkel'] ?? '')),
    trim((string) ($_POST['biaya'] ?? '0')),
    trim((string) ($_POST['catatan'] ?? '')),
    (int) ($_POST['id'] ?? 0),
    pengguna_id_login(),
]);
header('Location: ../user/servis.php?status=ubah');
exit;
