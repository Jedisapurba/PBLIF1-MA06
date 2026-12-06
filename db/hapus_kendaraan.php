<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/kendaraan.php');
    exit;
}

$db = koneksi_database();
$id = (int) ($_POST['id'] ?? 0);
$check = $db->prepare(
    'SELECT COUNT(*) FROM servis s
     JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
     WHERE k.id_kendaraan = ? AND k.id_pengguna = ?'
);
$check->execute([$id, pengguna_id_login()]);
if ((int) $check->fetchColumn() > 0) {
    header('Location: ../user/kendaraan.php?status=digunakan');
    exit;
}

$query = $db->prepare('DELETE FROM kendaraan WHERE id_kendaraan = ? AND id_pengguna = ?');
$query->execute([$id, pengguna_id_login()]);
header('Location: ../user/kendaraan.php?status=' . ($query->rowCount() ? 'hapus' : 'tidak_ditemukan'));
exit;
