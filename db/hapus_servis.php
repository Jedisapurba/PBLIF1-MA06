<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/servis.php');
    exit;
}

$query = koneksi_database()->prepare(
    'DELETE s FROM servis s
     JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
     WHERE s.id_servis = ? AND k.id_pengguna = ?'
);
$query->execute([(int) ($_POST['id'] ?? 0), pengguna_id_login()]);
header('Location: ../user/servis.php?status=' . ($query->rowCount() ? 'hapus' : 'tidak_ditemukan'));
exit;
