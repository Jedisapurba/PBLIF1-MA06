<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/koneksi.php';

wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../user/kendaraan.php');
    exit;
}

$db = koneksi_database();
$query = $db->prepare(
    'INSERT INTO kendaraan (id_pengguna, no_polisi, merk, tipe, tahun)
     VALUES (?, ?, ?, ?, ?)'
);

try {
    $query->execute([
        pengguna_id_login(),
        strtoupper(trim((string) ($_POST['polisi'] ?? ''))),
        trim((string) ($_POST['nama'] ?? '')),
        trim((string) ($_POST['jenis'] ?? '')),
        (int) ($_POST['tahun'] ?? 0),
    ]);
    header('Location: ../user/kendaraan.php?status=tambah');
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    header('Location: ../user/kendaraan.php?status=' . ($exception->getCode() === '23000' ? 'duplikat' : 'gagal'));
}
exit;
