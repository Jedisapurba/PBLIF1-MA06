<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/jenis_sevis.php');
    exit;
}

$query = koneksi_database()->prepare(
    'INSERT INTO jenis_servis (nama_servis, interval_km, interval_bulan, keterangan)
     VALUES (?, ?, ?, ?)'
);
$query->execute([
    trim((string) ($_POST['nama'] ?? '')),
    ($_POST['interval_km'] ?? '') === '' ? null : (int) $_POST['interval_km'],
    ($_POST['interval_bulan'] ?? '') === '' ? null : (int) $_POST['interval_bulan'],
    trim((string) ($_POST['keterangan'] ?? '')),
]);
header('Location: ../user/jenis_sevis.php?status=tambah');
exit;
