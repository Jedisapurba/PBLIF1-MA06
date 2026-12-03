<?php

require_once __DIR__ . '/servis_api.php';
require_once __DIR__ . '/koneksi.php';

api_require('POST', 'csrf_servis');
$id = api_post_id('ID data servis kendaraan tidak valid.');
$data = servis_api_validated_data();

try {
    $db = koneksi_database();
    $kendaraan = $db->prepare(
        'SELECT 1 FROM kendaraan
         WHERE id_kendaraan = :kendaraan AND id_pengguna = :pengguna'
    );
    $kendaraan->execute([
        'kendaraan' => $data['kendaraanId'],
        'pengguna' => (int) (pengguna_login()['id_pengguna'] ?? 0),
    ]);
    if (!$kendaraan->fetchColumn()) {
        api_response(['message' => 'Kendaraan yang dipilih tidak ditemukan.'], 422);
    }

    $query = $db->prepare(
        'UPDATE servis s
         INNER JOIN kendaraan pemilik
            ON pemilik.id_kendaraan = s.id_kendaraan
           AND pemilik.id_pengguna = :pengguna
         SET s.id_kendaraan = :kendaraan, s.id_jenis = :jenis, s.tanggal = :tanggal,
             s.kilometer = :kilometer, s.bengkel = :bengkel,
             s.biaya = :biaya, s.catatan = :catatan
         WHERE s.id_servis = :id'
    );
    $query->execute([
        'pengguna' => (int) (pengguna_login()['id_pengguna'] ?? 0),
        'kendaraan' => $data['kendaraanId'],
        'jenis' => $data['jenisId'],
        'tanggal' => $data['tanggal'],
        'kilometer' => $data['kilometer'],
        'bengkel' => $data['bengkel'],
        'biaya' => $data['biaya'],
        'catatan' => $data['catatan'],
        'id' => $id,
    ]);

    if ($query->rowCount() === 0) {
        $check = $db->prepare(
            'SELECT 1
             FROM servis s
             INNER JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
             WHERE s.id_servis = :id AND k.id_pengguna = :pengguna'
        );
        $check->execute([
            'id' => $id,
            'pengguna' => (int) (pengguna_login()['id_pengguna'] ?? 0),
        ]);

        if (!$check->fetchColumn()) {
            api_response(['message' => 'Data servis kendaraan tidak ditemukan.'], 404);
        }
    }

    api_response(['message' => 'Data servis kendaraan berhasil diperbarui.']);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        api_response(['message' => 'Kendaraan atau jenis servis yang dipilih tidak ditemukan.'], 422);
    }

    error_log('Service history update database error: ' . $exception->getMessage());
    api_response(['message' => 'Data servis kendaraan tidak dapat diperbarui.'], 500);
}
