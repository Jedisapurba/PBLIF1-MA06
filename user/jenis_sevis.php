<?php
require_once __DIR__ . '/../db/auth.php';
require_once __DIR__ . '/../db/koneksi.php';

wajib_login();
$penggunaAktif = pengguna_login();
$db = koneksi_database();
$jenisServis = $db->query(
    'SELECT id_jenis, nama_servis, interval_km, interval_bulan, keterangan
     FROM jenis_servis
     ORDER BY id_jenis DESC'
)->fetchAll();

$edit = null;
if (isset($_GET['edit'])) {
    $query = $db->prepare(
        'SELECT id_jenis, nama_servis, interval_km, interval_bulan, keterangan
         FROM jenis_servis
         WHERE id_jenis = ?'
    );
    $query->execute([(int) $_GET['edit']]);
    $edit = $query->fetch() ?: null;
}

$pesan = [
    'tambah' => 'Jenis servis berhasil ditambahkan.',
    'ubah' => 'Jenis servis berhasil diubah.',
    'hapus' => 'Jenis servis berhasil dihapus.',
    'digunakan' => 'Jenis servis masih digunakan pada catatan servis.',
    'tidak_ditemukan' => 'Jenis servis tidak ditemukan.',
    'gagal' => 'Jenis servis gagal disimpan. Periksa kembali datanya.',
];
$status = $_GET['status'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jenis Servis | Servis Kendaraan Pribadi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link href="../assets/css/theme.css?v=<?= filemtime(__DIR__ . '/../assets/css/theme.css') ?>" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
  <?php require __DIR__ . '/topbar.php'; ?>
  <div class="container-fluid">
    <div class="row app-page-layout">
    <?php $menuAktif = 'jenis_sevis'; require __DIR__ . '/sidebar.php'; ?>
    <main class="app-main col-12 p-3 p-md-4">
      <div class="app-content">
        <h1 class="h2 fw-bold mb-1">Jenis Servis</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb small mb-4">
            <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
            <li class="breadcrumb-item">Data Master</li>
            <li class="breadcrumb-item active" aria-current="page">Jenis Servis</li>
          </ol>
        </nav>
        <?php if (isset($pesan[$status])): ?>
          <div class="alert alert-info" role="status"><?= htmlspecialchars($pesan[$status], ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="d-flex flex-column flex-md-row gap-2 align-items-md-center mb-4">
          <button class="btn btn-primary px-4" id="btnTambahJenis" type="button" data-bs-toggle="modal" data-bs-target="#modalJenisServis">
            <span aria-hidden="true">+</span> Tambah Data
          </button>
          <div class="flex-grow-1 filter-search">
            <label class="visually-hidden" for="cariJenis">Cari jenis servis</label>
            <input class="form-control" id="cariJenis" type="search" placeholder="Cari jenis servis...">
          </div>
        </div>

        <div class="modal fade" id="modalJenisServis" tabindex="-1" aria-labelledby="judulModalJenisServis" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <form id="formJenisServis" method="post" action="../db/<?= $edit ? 'ubah_jenis_servis.php' : 'tambah_jenis_servis.php' ?>">
              <div class="modal-header">
                <h2 class="modal-title fs-5" id="judulModalJenisServis"><?= $edit ? 'Edit Jenis Servis' : 'Tambah Jenis Servis' ?></h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
              <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?= (int) $edit['id_jenis'] ?>">
              <?php endif; ?>
              <div class="mb-3">
                <label for="nama" class="form-label">Nama Jenis Servis</label>
                <input class="form-control" id="nama" name="nama" type="text" maxlength="100" required value="<?= htmlspecialchars($edit['nama_servis'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
              </div>
              <fieldset class="mb-3">
                <legend class="form-label">Interval Servis <span class="text-body-secondary small">(isi minimal salah satu)</span></legend>
                <div class="row g-3">
                  <div class="col-12 col-sm-6">
                    <label for="interval_km" class="form-label">Kilometer</label>
                    <div class="input-group">
                      <input class="form-control" id="interval_km" name="interval_km" type="number" min="1" step="1" placeholder="Contoh: 5000" value="<?= htmlspecialchars((string) ($edit['interval_km'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                      <span class="input-group-text">km</span>
                    </div>
                  </div>
                  <div class="col-12 col-sm-6">
                    <label for="interval_bulan" class="form-label">Waktu</label>
                    <div class="input-group">
                      <input class="form-control" id="interval_bulan" name="interval_bulan" type="number" min="1" step="1" placeholder="Contoh: 6" value="<?= htmlspecialchars((string) ($edit['interval_bulan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                      <span class="input-group-text">bulan</span>
                    </div>
                  </div>
                </div>
              </fieldset>
              <div class="text-danger small mt-1" id="intervalError" hidden>Isi interval kilometer atau waktu.</div>
              <div>
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" maxlength="150" placeholder="Tambahkan keterangan (opsional)"><?= htmlspecialchars($edit['keterangan'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
              </div>
              </div>
              <div class="modal-footer">
                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" type="submit">Simpan</button>
              </div>
              </form>
            </div>
          </div>
        </div>

        <section class="card">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-services">
              <thead>
                <tr><th>No</th><th>Nama Jenis Servis</th><th>Interval Km/Waktu</th><th>Keterangan</th><th>Aksi</th></tr>
              </thead>
              <tbody id="bodyJenis">
                <?php foreach ($jenisServis as $index => $item): ?>
                  <?php
                  $intervalParts = [];
                  if ($item['interval_km'] !== null && $item['interval_km'] !== '') {
                      $intervalParts[] = number_format((float) $item['interval_km'], 0, ',', '.') . ' km';
                  }
                  if ($item['interval_bulan'] !== null && $item['interval_bulan'] !== '') {
                      $intervalParts[] = number_format((float) $item['interval_bulan'], 0, ',', '.') . ' bulan';
                  }
                  $intervalLabel = $intervalParts ? implode(' / ', $intervalParts) : '-';
                  $keterangan = (string) ($item['keterangan'] ?? '');
                  ?>
                  <tr data-search>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($item['nama_servis'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($intervalLabel, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($keterangan !== '' ? $keterangan : '-', ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                      <div class="btn-group">
                        <button class="btn btn-sm btn-outline-primary" type="button" data-jenis-action="lihat"
                          data-nama="<?= htmlspecialchars($item['nama_servis'], ENT_QUOTES, 'UTF-8') ?>"
                          data-interval="<?= htmlspecialchars($intervalLabel, ENT_QUOTES, 'UTF-8') ?>"
                          data-keterangan="<?= htmlspecialchars($keterangan !== '' ? $keterangan : '-', ENT_QUOTES, 'UTF-8') ?>">Lihat</button>
                        <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $item['id_jenis'] ?>">Edit</a>
                        <button class="btn btn-sm btn-outline-danger" type="button" data-jenis-action="hapus"
                          data-id="<?= (int) $item['id_jenis'] ?>"
                          data-nama="<?= htmlspecialchars($item['nama_servis'], ENT_QUOTES, 'UTF-8') ?>">Hapus</button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php if (!$jenisServis): ?><tr><td class="text-center text-body-secondary py-4" colspan="5">Belum ada jenis servis.</td></tr><?php endif; ?>
                <tr id="barisTidakDitemukan" class="d-none"><td class="text-center text-body-secondary py-4" colspan="5">Jenis servis tidak ditemukan.</td></tr>
              </tbody>
            </table>
          </div>
        </section>
        <p id="statusJenis" class="visually-hidden" role="status" aria-live="polite"></p>

        <div class="modal fade" id="modalDetailJenis" tabindex="-1" aria-labelledby="judulDetailJenis" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h2 class="modal-title fs-5" id="judulDetailJenis">Detail Jenis Servis</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <dl class="modal-body row mb-0">
                <dt class="col-5">Nama Jenis Servis</dt><dd class="col-7" id="detailNamaJenis"></dd>
                <dt class="col-5">Interval Km/Waktu</dt><dd class="col-7" id="detailIntervalJenis"></dd>
                <dt class="col-5">Keterangan</dt><dd class="col-7 mb-0" id="detailKeteranganJenis"></dd>
              </dl>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalHapusJenis" tabindex="-1" aria-labelledby="judulHapusJenis" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <form method="post" action="../db/hapus_jenis_servis.php">
                <div class="modal-header">
                  <h2 class="modal-title fs-5" id="judulHapusJenis">Hapus Jenis Servis</h2>
                  <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id" id="hapusIdJenis">
                  <p>Anda yakin ingin menghapus jenis servis berikut?</p>
                  <div class="small text-body-secondary mb-1">Jenis servis yang akan dihapus</div>
                  <div class="border rounded p-2 mb-3 bg-body-tertiary" id="hapusRingkasJenis"></div>
                  <p class="text-danger small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer">
                  <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                  <button class="btn btn-danger" type="submit">Hapus</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
  <script src="../assets/js/jenis_sevis.js?v=<?= filemtime(__DIR__ . '/../assets/js/jenis_sevis.js') ?>"></script>
  <?php if ($edit): ?>
    <script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance(document.getElementById('modalJenisServis')).show());</script>
  <?php endif; ?>
</body>
</html>
