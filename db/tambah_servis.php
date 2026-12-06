<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/servis.php');
    exit;
}

$query = koneksi_database()->prepare(
    'INSERT INTO servis (id_kendaraan, id_jenis, tanggal, kilometer, bengkel, biaya, catatan)
     SELECT k.id_kendaraan, j.id_jenis, ?, ?, ?, ?, ?
     FROM kendaraan k
     JOIN jenis_servis j ON j.id_jenis = ?
     WHERE k.id_kendaraan = ? AND k.id_pengguna = ?'
);
$query->execute([
    (string) ($_POST['tanggal'] ?? ''),
    (int) ($_POST['km'] ?? 0),
    trim((string) ($_POST['bengkel'] ?? '')),
    trim((string) ($_POST['biaya'] ?? '0')),
    trim((string) ($_POST['catatan'] ?? '')),
    (int) ($_POST['jenis'] ?? 0),
    (int) ($_POST['kendaraan'] ?? 0),
    pengguna_id_login(),
]);
header('Location: ../user/servis.php?status=' . ($query->rowCount() ? 'tambah' : 'tidak_ditemukan'));
exit;
