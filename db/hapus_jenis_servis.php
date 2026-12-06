<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/jenis_sevis.php');
    exit;
}

$db = koneksi_database();
$id = (int) ($_POST['id'] ?? 0);
$check = $db->prepare('SELECT COUNT(*) FROM servis WHERE id_jenis = ?');
$check->execute([$id]);
if ((int) $check->fetchColumn() > 0) {
    header('Location: ../user/jenis_sevis.php?status=digunakan');
    exit;
}

$query = $db->prepare('DELETE FROM jenis_servis WHERE id_jenis = ?');
$query->execute([$id]);
header('Location: ../user/jenis_sevis.php?status=' . ($query->rowCount() ? 'hapus' : 'tidak_ditemukan'));
exit;
