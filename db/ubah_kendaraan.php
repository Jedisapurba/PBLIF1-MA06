<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/kendaraan.php');
    exit;
}

$query = koneksi_database()->prepare(
    'UPDATE kendaraan
     SET no_polisi = ?, merk = ?, tipe = ?, tahun = ?
     WHERE id_kendaraan = ? AND id_pengguna = ?'
);

try {
    $query->execute([
        strtoupper(trim((string) ($_POST['polisi'] ?? ''))),
        trim((string) ($_POST['nama'] ?? '')),
        trim((string) ($_POST['jenis'] ?? '')),
        (int) ($_POST['tahun'] ?? 0),
        (int) ($_POST['id'] ?? 0),
        pengguna_id_login(),
    ]);
    header('Location: ../user/kendaraan.php?status=ubah');
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    header('Location: ../user/kendaraan.php?status=' . ($exception->getCode() === '23000' ? 'duplikat' : 'gagal'));
}
exit;
