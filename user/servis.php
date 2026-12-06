<?php
require_once __DIR__ . '/../db/auth.php';
require_once __DIR__ . '/../db/koneksi.php';

wajib_login();
$penggunaAktif = pengguna_login();
$penggunaId = pengguna_id_login();
$db = koneksi_database();

$query = $db->prepare(
    'SELECT id_kendaraan, merk, no_polisi FROM kendaraan
     WHERE id_pengguna = ? ORDER BY merk'
);
$query->execute([$penggunaId]);
$kendaraan = $query->fetchAll();
$jenisServis = $db->query(
    'SELECT id_jenis, nama_servis FROM jenis_servis ORDER BY nama_servis'
)->fetchAll();

$query = $db->prepare(
    'SELECT s.id_servis, s.id_kendaraan, s.id_jenis, s.tanggal, s.kilometer,
            s.bengkel, s.biaya, s.catatan, k.merk, k.no_polisi, j.nama_servis
     FROM servis s
     JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
     JOIN jenis_servis j ON j.id_jenis = s.id_jenis
     WHERE k.id_pengguna = ?
     ORDER BY s.tanggal DESC, s.id_servis DESC'
);
$query->execute([$penggunaId]);
$riwayat = $query->fetchAll();

$edit = null;
if (isset($_GET['edit'])) {
    $query = $db->prepare(
        'SELECT s.id_servis, s.id_kendaraan, s.id_jenis, s.tanggal, s.kilometer,
                s.bengkel, s.biaya, s.catatan
         FROM servis s
         JOIN kendaraan k ON k.id_kendaraan = s.id_kendaraan
         WHERE s.id_servis = ? AND k.id_pengguna = ?'
    );
    $query->execute([(int) $_GET['edit'], $penggunaId]);
    $edit = $query->fetch() ?: null;
}

$pesan = [
    'tambah' => 'Catatan servis berhasil ditambahkan.',
    'ubah' => 'Catatan servis berhasil diubah.',
    'hapus' => 'Catatan servis berhasil dihapus.',
    'tidak_ditemukan' => 'Catatan servis, kendaraan, atau jenis servis tidak ditemukan.',
    'gagal' => 'Catatan servis gagal disimpan. Periksa kembali datanya.',
];
$status = $_GET['status'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Servis Kendaraan | Servis Kendaraan Pribadi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link href="../assets/css/theme.css?v=<?= filemtime(__DIR__ . '/../assets/css/theme.css') ?>" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
  <?php require __DIR__ . '/topbar.php'; ?>
  <div class="container-fluid">
    <div class="row app-page-layout">
    <?php $menuAktif = 'servis'; require __DIR__ . '/sidebar.php'; ?>
    <main class="app-main col-12 p-3 p-md-4">
      <div class="app-content">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
          <div>
            <h1 class="h2 fw-bold mb-1">Servis Kendaraan</h1>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
                <li class="breadcrumb-item">Transaksi</li>
                <li class="breadcrumb-item active" aria-current="page">Servis Kendaraan</li>
              </ol>
            </nav>
          </div>
          <button class="btn btn-primary" id="btnTambah" type="button" data-bs-toggle="modal" data-bs-target="#modalServis">+ Tambah Data</button>
        </div>
        <?php if (isset($pesan[$status])): ?>
          <div class="alert alert-info" role="status"><?= htmlspecialchars($pesan[$status], ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="modal fade" id="modalServis" tabindex="-1" aria-labelledby="judulModalServis" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <form method="post" action="../db/<?= $edit ? 'ubah_servis.php' : 'tambah_servis.php' ?>">
              <div class="modal-header">
                <h2 class="modal-title fs-5" id="judulModalServis"><?= $edit ? 'Edit Servis Kendaraan' : 'Tambah Servis Kendaraan' ?></h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <div class="modal-body">
              <?php if ($edit): ?>
                <input type="hidden" name="id" value="<?= (int) $edit['id_servis'] ?>">
              <?php endif; ?>
              <p class="text-body-secondary small">Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label for="tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                  <input class="form-control" id="tanggal" name="tanggal" type="date" required value="<?= htmlspecialchars($edit['tanggal'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-12 col-md-6">
                  <label for="kendaraan" class="form-label fw-semibold">Kendaraan <span class="text-danger">*</span></label>
                  <select class="form-select" id="kendaraan" name="kendaraan" required>
                    <option value="">Pilih kendaraan</option>
                    <?php foreach ($kendaraan as $item): ?>
                      <option value="<?= (int) $item['id_kendaraan'] ?>" <?= (int) ($edit['id_kendaraan'] ?? 0) === (int) $item['id_kendaraan'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['merk'] . ' (' . $item['no_polisi'] . ')', ENT_QUOTES, 'UTF-8') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12 col-md-6">
                  <label for="jenis" class="form-label fw-semibold">Jenis Servis <span class="text-danger">*</span></label>
                  <select class="form-select" id="jenis" name="jenis" required>
                    <option value="">Pilih jenis servis</option>
                    <?php foreach ($jenisServis as $item): ?>
                      <option value="<?= (int) $item['id_jenis'] ?>" <?= (int) ($edit['id_jenis'] ?? 0) === (int) $item['id_jenis'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['nama_servis'], ENT_QUOTES, 'UTF-8') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12 col-md-6">
                  <label for="bengkel" class="form-label fw-semibold">Bengkel</label>
                  <input class="form-control" id="bengkel" name="bengkel" type="text" maxlength="100" placeholder="Nama bengkel..." value="<?= htmlspecialchars($edit['bengkel'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-12 col-md-6">
                  <label for="km" class="form-label fw-semibold">Kilometer <span class="text-danger">*</span></label>
                  <input class="form-control" id="km" name="km" type="number" min="0" required placeholder="Contoh: 15200" value="<?= htmlspecialchars((string) ($edit['kilometer'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-12 col-md-6">
                  <label for="biaya" class="form-label fw-semibold">Biaya (Rp) <span class="text-danger">*</span></label>
                  <input class="form-control" id="biaya" name="biaya" type="number" min="0" step="0.01" required placeholder="Contoh: 65000" value="<?= htmlspecialchars((string) ($edit['biaya'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="col-12">
                  <label for="catatan" class="form-label fw-semibold">Catatan</label>
                  <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Catatan servis (opsional)"><?= htmlspecialchars($edit['catatan'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
              </div>
              </div>
              <div class="modal-footer">
                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Simpan' ?></button>
              </div>
              </form>
            </div>
          </div>
        </div>

        <section class="card mb-4" aria-labelledby="judulFilter">
          <div class="card-body">
            <h2 class="h6 fw-bold mb-3" id="judulFilter">Filter Servis Kendaraan</h2>
            <form id="formFilterServis" class="row g-3 align-items-end">
              <div class="col-12 col-sm-6 col-xl">
                <label class="form-label fw-semibold" for="filterKendaraan">Kendaraan</label>
                <select class="form-select" id="filterKendaraan">
                  <option value="">Semua kendaraan</option>
                  <?php foreach ($kendaraan as $item): ?>
                    <option value="<?= (int) $item['id_kendaraan'] ?>"><?= htmlspecialchars($item['merk'] . ' (' . $item['no_polisi'] . ')', ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-sm-6 col-xl">
                <label class="form-label fw-semibold" for="filterJenis">Jenis Servis</label>
                <select class="form-select" id="filterJenis">
                  <option value="">Semua jenis servis</option>
                  <?php foreach ($jenisServis as $item): ?>
                    <option value="<?= (int) $item['id_jenis'] ?>"><?= htmlspecialchars($item['nama_servis'], ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12 col-sm-6 col-xl">
                <label class="form-label fw-semibold" for="filterBengkel">Bengkel</label>
                <input class="form-control" id="filterBengkel" type="search" placeholder="Cari bengkel...">
              </div>
              <div class="col-12 col-sm-6 col-xl">
                <label class="form-label fw-semibold" for="filterTanggalMulai">Tanggal Mulai</label>
                <input class="form-control" id="filterTanggalMulai" type="date">
              </div>
              <div class="col-12 col-sm-6 col-xl">
                <label class="form-label fw-semibold" for="filterTanggalSelesai">Tanggal Selesai</label>
                <input class="form-control" id="filterTanggalSelesai" type="date">
                <div class="invalid-feedback">Tanggal selesai tidak boleh sebelum tanggal mulai.</div>
              </div>
              <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary px-4" type="submit">Cari / Filter</button>
                <button class="btn btn-outline-secondary" id="btnResetFilter" type="button">Reset</button>
              </div>
            </form>
          </div>
        </section>

        <section class="card" aria-labelledby="judulDaftar">
          <div class="card-body">
            <h2 class="h6 fw-bold mb-3" id="judulDaftar">Daftar Servis Kendaraan</h2>
            <div class="table-responsive">
              <table class="table table-hover mb-0 table-data">
                <thead>
                  <tr><th>Tanggal</th><th>Kendaraan</th><th>Jenis Servis</th><th>Bengkel</th><th>Kilometer</th><th>Biaya</th><th>Catatan</th><th>Aksi</th></tr>
                </thead>
                <tbody id="bodyServis">
                  <?php foreach ($riwayat as $item): ?>
                    <?php
                    $kendaraanLabel = $item['merk'] . ' (' . $item['no_polisi'] . ')';
                    $tanggalLabel = date('d/m/Y', strtotime($item['tanggal']));
                    $kilometerLabel = number_format((float) $item['kilometer'], 0, ',', '.');
                    $biayaLabel = 'Rp ' . number_format((float) $item['biaya'], 0, ',', '.');
                    ?>
                    <tr data-servis-row
                      data-tanggal="<?= htmlspecialchars($item['tanggal'], ENT_QUOTES, 'UTF-8') ?>"
                      data-kendaraan-id="<?= (int) $item['id_kendaraan'] ?>"
                      data-kendaraan="<?= htmlspecialchars($kendaraanLabel, ENT_QUOTES, 'UTF-8') ?>"
                      data-jenis-id="<?= (int) $item['id_jenis'] ?>"
                      data-jenis="<?= htmlspecialchars($item['nama_servis'], ENT_QUOTES, 'UTF-8') ?>"
                      data-bengkel="<?= htmlspecialchars((string) ($item['bengkel'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                      data-kilometer="<?= htmlspecialchars((string) $item['kilometer'], ENT_QUOTES, 'UTF-8') ?>"
                      data-biaya="<?= htmlspecialchars((string) $item['biaya'], ENT_QUOTES, 'UTF-8') ?>"
                      data-catatan="<?= htmlspecialchars((string) ($item['catatan'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                      <td><?= htmlspecialchars($tanggalLabel, ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($kendaraanLabel, ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($item['nama_servis'], ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars((string) ($item['bengkel'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($kilometerLabel, ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars($biayaLabel, ENT_QUOTES, 'UTF-8') ?></td>
                      <td><?= htmlspecialchars((string) ($item['catatan'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                      <td>
                        <div class="btn-group">
                          <button class="btn btn-sm btn-outline-secondary" type="button" data-servis-action="lihat">Lihat</button>
                          <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $item['id_servis'] ?>">Edit</a>
                          <button class="btn btn-sm btn-outline-danger" type="button" data-servis-action="hapus" data-id="<?= (int) $item['id_servis'] ?>">Hapus</button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  <?php if (!$riwayat): ?><tr><td class="text-center text-body-secondary py-4" colspan="8">Belum ada catatan servis.</td></tr><?php endif; ?>
                  <tr id="barisServisTidakDitemukan" class="d-none"><td class="text-center text-body-secondary py-4" colspan="8">Data tidak ditemukan.</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>
        <p id="statusFilterServis" class="visually-hidden" role="status" aria-live="polite"></p>

        <div class="modal fade" id="modalDetailServis" tabindex="-1" aria-labelledby="judulDetailServis" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <h2 class="modal-title fs-5" id="judulDetailServis">Detail Servis Kendaraan</h2>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
              </div>
              <dl class="modal-body row g-3 mb-0" id="detailBodyServis"></dl>
              <div class="modal-footer">
                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalHapusServis" tabindex="-1" aria-labelledby="judulHapusServis" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <form method="post" action="../db/hapus_servis.php">
                <div class="modal-header">
                  <h2 class="modal-title fs-5" id="judulHapusServis">Hapus Servis Kendaraan</h2>
                  <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                  <input type="hidden" name="id" id="hapusIdServis">
                  <p>Anda yakin ingin menghapus data servis kendaraan berikut?</p>
                  <div class="small text-body-secondary mb-1">Data servis kendaraan yang akan dihapus</div>
                  <div class="border rounded p-2 mb-3 bg-body-tertiary" id="hapusRingkasServis"></div>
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
  <script src="../assets/js/servis.js?v=<?= filemtime(__DIR__ . '/../assets/js/servis.js') ?>"></script>
  <?php if ($edit): ?>
    <script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance(document.getElementById('modalServis')).show());</script>
  <?php endif; ?>
</body>
</html>
