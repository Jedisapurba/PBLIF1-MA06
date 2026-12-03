<?php
require_once __DIR__ . '/../db/auth.php';
wajib_login();
$penggunaAktif = pengguna_login();
$idPengguna = (int) ($penggunaAktif['id_pengguna'] ?? 0);

require_once __DIR__ . '/../db/koneksi.php';

$kesalahanDatabase = false;
$ringkasan = null;
$servisTerakhir = null;
$servisPerKendaraan = [];
$biayaBulanan = array_fill(1, 12, 0);

try {
    $db = koneksi_database();

    $queryRingkasan = $db->prepare(
        'SELECT
            (SELECT COUNT(*) FROM kendaraan WHERE id_pengguna = :pengguna_kendaraan) AS total_kendaraan,
            COALESCE((
                SELECT SUM(s.biaya)
                FROM servis s
                INNER JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
                WHERE k.id_pengguna = :pengguna_servis
            ), 0) AS total_biaya'
    );
    $queryRingkasan->execute([
        'pengguna_kendaraan' => $idPengguna,
        'pengguna_servis' => $idPengguna,
    ]);
    $ringkasan = $queryRingkasan->fetch();

    $queryServisTerakhir = $db->prepare(
        'SELECT s.tanggal, js.nama_servis, k.merk, k.tipe
         FROM servis s
         INNER JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
         INNER JOIN jenis_servis js ON js.id_jenis = s.id_jenis
         WHERE k.id_pengguna = :pengguna
         ORDER BY s.tanggal DESC, s.id_servis DESC
         LIMIT 1'
    );
    $queryServisTerakhir->execute(['pengguna' => $idPengguna]);
    $servisTerakhir = $queryServisTerakhir->fetch() ?: null;

    $queryServisPerKendaraan = $db->prepare(
        'SELECT
            k.id_kendaraan,
            k.no_polisi,
            k.merk,
            k.tipe,
            s.tanggal,
            s.kilometer,
            js.nama_servis,
            js.interval_km,
            js.interval_bulan
         FROM kendaraan k
         LEFT JOIN servis s ON s.id_servis = (
            SELECT s2.id_servis
            FROM servis s2
            WHERE s2.id_kendaraan = k.id_kendaraan
            ORDER BY s2.tanggal DESC, s2.id_servis DESC
            LIMIT 1
         )
         LEFT JOIN jenis_servis js ON js.id_jenis = s.id_jenis
         WHERE k.id_pengguna = :pengguna
         ORDER BY k.merk, k.tipe, k.no_polisi'
    );
    $queryServisPerKendaraan->execute(['pengguna' => $idPengguna]);
    $servisPerKendaraan = $queryServisPerKendaraan->fetchAll();

    $queryBiayaBulanan = $db->prepare(
        'SELECT MONTH(s.tanggal) AS bulan, SUM(s.biaya) AS total_biaya
         FROM servis s
         INNER JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
         WHERE k.id_pengguna = :pengguna
         GROUP BY MONTH(s.tanggal)'
    );
    $queryBiayaBulanan->execute(['pengguna' => $idPengguna]);

    foreach ($queryBiayaBulanan->fetchAll() as $barisBiaya) {
        $biayaBulanan[(int) $barisBiaya['bulan']] = (float) $barisBiaya['total_biaya'];
    }
} catch (PDOException $exception) {
    error_log('Dashboard database error: ' . $exception->getMessage());
    $kesalahanDatabase = true;
}

$formatRupiah = static function ($jumlah): string {
    return 'Rp ' . number_format((float) $jumlah, 0, ',', '.');
};

$formatTanggal = static function (string $tanggal): string {
    return date('d/m/Y', strtotime($tanggal));
};
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Servis Kendaraan Pribadi</title>
  <link href="../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>" rel="stylesheet">
  <link href="../assets/css/dashboard.css?v=<?= filemtime(__DIR__ . '/../assets/css/dashboard.css') ?>" rel="stylesheet">
</head>
<body>
  <a class="skip-link" href="#konten">Lewati ke konten</a>

  <?php require __DIR__ . '/topbar.php'; ?>

  <div class="page-layout d-lg-flex">
    <?php $menuAktif = 'dashboard'; require __DIR__ . '/sidebar.php'; ?>

    <main id="konten" class="flex-grow-1 p-3 p-md-4">
      <div class="page-content">
        <h1 class="h2 fw-bold mb-1">Dashboard</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb small mb-4">
            <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
          </ol>
        </nav>

        <?php if ($kesalahanDatabase): ?>
          <div class="alert alert-danger" role="alert">
            Data dashboard tidak dapat dimuat karena database tidak tersedia. Periksa konfigurasi dan koneksi database.
          </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
          <div class="col-12 col-md-4">
            <div class="stat-card">
              <div class="text-body-secondary small">Total Kendaraan</div>
              <div class="metric-value mt-2"><?= $kesalahanDatabase ? '—' : number_format((int) $ringkasan['total_kendaraan'], 0, ',', '.') ?></div>
              <div class="text-body-secondary small mt-2">Terdaftar</div>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="stat-card">
              <div class="text-body-secondary small">Total Biaya Servis</div>
              <div class="metric-value mt-2"><?= $kesalahanDatabase ? '—' : htmlspecialchars($formatRupiah($ringkasan['total_biaya']), ENT_QUOTES, 'UTF-8') ?></div>
              <div class="text-body-secondary small mt-2">Semua periode</div>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="stat-card">
              <div class="text-body-secondary small">Servis Terakhir</div>
              <?php if ($kesalahanDatabase): ?>
                <div class="metric-value mt-2">—</div>
                <div class="text-body-secondary small mt-2">Data tidak dapat dimuat</div>
              <?php elseif ($servisTerakhir !== null): ?>
                <div class="metric-value mt-2"><?= htmlspecialchars($formatTanggal($servisTerakhir['tanggal']), ENT_QUOTES, 'UTF-8') ?></div>
                <div class="text-body-secondary small mt-2"><?= htmlspecialchars($servisTerakhir['nama_servis'] . ' - ' . $servisTerakhir['merk'] . ' ' . $servisTerakhir['tipe'], ENT_QUOTES, 'UTF-8') ?></div>
              <?php else: ?>
                <div class="metric-value mt-2">—</div>
                <div class="text-body-secondary small mt-2">Belum ada data servis</div>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="card mb-4">
          <div class="card-body p-0">
            <h2 class="h5 fw-bold px-3 pt-3 pb-2 mb-0">Servis Terakhir per Kendaraan</h2>
            <div class="table-responsive">
              <table class="table table-dashboard table-hover align-middle mb-0">
                <thead>
                  <tr>
                    <th scope="col">Kendaraan</th>
                    <th scope="col">Jenis Servis</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Kilometer</th>
                    <th scope="col">Pengingat</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($kesalahanDatabase): ?>
                    <tr><td colspan="5">Data tidak dapat dimuat.</td></tr>
                  <?php elseif ($servisPerKendaraan === []): ?>
                    <tr><td colspan="5">Belum ada kendaraan terdaftar.</td></tr>
                  <?php else: ?>
                    <?php foreach ($servisPerKendaraan as $kendaraan): ?>
                      <?php
                      $namaKendaraan = $kendaraan['merk'] . ' ' . $kendaraan['tipe'] . ' - ' . $kendaraan['no_polisi'];
                      $pengingat = 'Belum ada data servis';
                      if ($kendaraan['tanggal'] !== null) {
                          $pengingat = 'Interval servis belum diatur';
                          $pengingatParts = [];
                          if ($kendaraan['interval_km'] !== null) {
                              $kmBerikutnya = (int) $kendaraan['kilometer'] + (int) $kendaraan['interval_km'];
                              $pengingatParts[] = 'pada ' . number_format($kmBerikutnya, 0, ',', '.') . ' km';
                          }
                          if ($kendaraan['interval_bulan'] !== null) {
                              $tanggalBerikutnya = (new DateTimeImmutable($kendaraan['tanggal']))
                                  ->modify('+' . (int) $kendaraan['interval_bulan'] . ' months')
                                  ->format('d/m/Y');
                              $pengingatParts[] = 'pada ' . $tanggalBerikutnya;
                          }
                          if ($pengingatParts !== []) {
                              $pengingat = 'Servis berikutnya ' . implode(' atau ', $pengingatParts);
                          }
                      }
                      ?>
                      <tr>
                        <td><?= htmlspecialchars($namaKendaraan, ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $kendaraan['nama_servis'] === null ? '—' : htmlspecialchars($kendaraan['nama_servis'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $kendaraan['tanggal'] === null ? '—' : htmlspecialchars($formatTanggal($kendaraan['tanggal']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $kendaraan['kilometer'] === null ? '—' : number_format((int) $kendaraan['kilometer'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($pengingat, ENT_QUOTES, 'UTF-8') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <h2 class="h5 fw-bold mb-3">Grafik Biaya Servis per Bulan</h2>
            <div class="chart-scroll">
              <div id="grafikBiaya" class="chart-wrap" role="img" aria-label="Grafik biaya servis per bulan" aria-describedby="grafikBiayaDeskripsi"<?= $kesalahanDatabase ? '' : ' data-biaya-bulanan="' . htmlspecialchars(json_encode(array_values($biayaBulanan)), ENT_QUOTES, 'UTF-8') . '"' ?>></div>
            </div>
            <p id="grafikBiayaDeskripsi" class="visually-hidden"><?= $kesalahanDatabase ? 'Data grafik tidak dapat dimuat.' : '' ?></p>
          </div>
        </div>
      </div>
    </main>
  </div>
  <script src="../assets/js/common-ui.js"></script>
  <script src="../assets/js/dashboard.js?v=<?= filemtime(__DIR__ . '/../assets/js/dashboard.js') ?>"></script>
</body>
</html>
