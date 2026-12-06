<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/jenis_sevis.php');
    exit;
}

$query = koneksi_database()->prepare(
    'UPDATE jenis_servis
     SET nama_servis = ?, interval_km = ?, interval_bulan = ?, keterangan = ?
     WHERE id_jenis = ?'
);
$query->execute([
    trim((string) ($_POST['nama'] ?? '')),
    ($_POST['interval_km'] ?? '') === '' ? null : (int) $_POST['interval_km'],
    ($_POST['interval_bulan'] ?? '') === '' ? null : (int) $_POST['interval_bulan'],
    trim((string) ($_POST['keterangan'] ?? '')),
    (int) ($_POST['id'] ?? 0),
]);
header('Location: ../user/jenis_sevis.php?status=ubah');
exit;
