<?php
require_once __DIR__ . '/../db/auth.php';
require_once __DIR__ . '/../db/koneksi.php';

wajib_login();
$penggunaAktif = pengguna_login();
$penggunaId = pengguna_id_login();
$db = koneksi_database();

$query = $db->prepare(
    'SELECT id_kendaraan, no_polisi, merk, tipe, tahun
     FROM kendaraan
     WHERE id_pengguna = ?
     ORDER BY id_kendaraan DESC'
);
$query->execute([$penggunaId]);
$kendaraan = $query->fetchAll();

$edit = null;
if (isset($_GET['edit'])) {
    $query = $db->prepare(
        'SELECT id_kendaraan, no_polisi, merk, tipe, tahun
         FROM kendaraan
         WHERE id_kendaraan = ? AND id_pengguna = ?'
    );
    $query->execute([(int) $_GET['edit'], $penggunaId]);
    $edit = $query->fetch() ?: null;
}

$pesan = [
    'tambah' => 'Kendaraan berhasil ditambahkan.',
    'ubah' => 'Kendaraan berhasil diubah.',
    'hapus' => 'Kendaraan berhasil dihapus.',
    'duplikat' => 'Nomor polisi sudah digunakan.',
    'digunakan' => 'Kendaraan masih memiliki catatan servis.',
    'tidak_ditemukan' => 'Kendaraan tidak ditemukan.',
    'gagal' => 'Kendaraan gagal disimpan. Periksa kembali datanya.',
];
$status = $_GET['status'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Kendaraan | Servis Kendaraan Pribadi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link href="../assets/css/theme.css?v=<?= filemtime(__DIR__ . '/../assets/css/theme.css') ?>" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
  <?php require __DIR__ . '/topbar.php'; ?>
  <div class="container-fluid">
    <div class="row app-page-layout">
      <?php $menuAktif = 'kendaraan'; require __DIR__ . '/sidebar.php'; ?>
      <main id="konten" class="app-main col-12 p-3 p-md-4">
        <div class="app-content">
          <h1 class="h2 fw-bold mb-1">Data Kendaraan</h1>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-4">
              <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
              <li class="breadcrumb-item">Data Master</li>
              <li class="breadcrumb-item active" aria-current="page">Kendaraan</li>
            </ol>
          </nav>

          <section aria-label="Daftar kendaraan">
            <div class="d-flex flex-column flex-md-row gap-2 align-items-md-center mb-4">
              <button class="btn btn-primary px-4" type="button" data-bs-toggle="modal" data-bs-target="#modalKendaraan">
                <span aria-hidden="true">+</span> Tambah Data
              </button>
              <button class="btn btn-outline-secondary px-4" type="button" id="btnFilter" data-bs-toggle="collapse" data-bs-target="#panelFilter" aria-expanded="false" aria-controls="panelFilter">
                Filter
              </button>
              <div class="flex-grow-1 filter-search">
                <label for="cariKendaraan" class="visually-hidden">Cari nama atau nomor polisi</label>
                <input type="search" class="form-control" id="cariKendaraan" placeholder="Cari nama / plat...">
              </div>
            </div>

            <div class="collapse mb-3" id="panelFilter">
              <div class="card">
                <div class="card-body">
                  <div class="row g-3 align-items-end">
                    <div class="col-12 col-sm-6 col-lg-4">
                      <label for="filterJenis" class="form-label fw-semibold">Jenis Kendaraan</label>
                      <select class="form-select" id="filterJenis">
                        <option value="">Semua jenis</option>
                        <option value="Motor">Motor</option>
                        <option value="Mobil">Mobil</option>
                      </select>
                    </div>
                    <div class="col-auto">
                      <button class="btn btn-outline-secondary" type="button" id="btnResetFilter">Reset filter</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <?php if (isset($pesan[$status])): ?>
              <div class="alert alert-info" role="status"><?= htmlspecialchars($pesan[$status], ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <div class="card">
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 table-vehicles">
                  <caption class="visually-hidden">Daftar kendaraan yang terdaftar</caption>
                  <thead>
                    <tr>
                      <th scope="col">No</th>
                      <th scope="col">Nama Kendaraan</th>
                      <th scope="col">Jenis</th>
                      <th scope="col">No. Polisi</th>
                      <th scope="col">Tahun</th>
                      <th scope="col">Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="bodyKendaraan">
                    <?php if (!$kendaraan): ?>
                      <tr><td colspan="6" class="text-center text-body-secondary py-4">Belum ada data kendaraan.</td></tr>
                    <?php else: ?>
                      <?php foreach ($kendaraan as $index => $item): ?>
                        <tr
                          data-search="<?= htmlspecialchars($item['merk'] . ' ' . $item['no_polisi'], ENT_QUOTES, 'UTF-8') ?>"
                          data-jenis="<?= htmlspecialchars($item['tipe'], ENT_QUOTES, 'UTF-8') ?>">
                          <td><?= $index + 1 ?></td>
                          <td><?= htmlspecialchars($item['merk'], ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars($item['tipe'], ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars($item['no_polisi'], ENT_QUOTES, 'UTF-8') ?></td>
                          <td><?= htmlspecialchars((string) $item['tahun'], ENT_QUOTES, 'UTF-8') ?></td>
                          <td>
                            <div class="d-inline-flex gap-2">
                              <button
                                class="btn btn-sm btn-outline-primary"
                                type="button"
                                data-kendaraan-action="lihat"
                                data-bs-toggle="modal"
                                data-bs-target="#modalDetail"
                                data-nama="<?= htmlspecialchars($item['merk'], ENT_QUOTES, 'UTF-8') ?>"
                                data-jenis="<?= htmlspecialchars($item['tipe'], ENT_QUOTES, 'UTF-8') ?>"
                                data-polisi="<?= htmlspecialchars($item['no_polisi'], ENT_QUOTES, 'UTF-8') ?>"
                                data-tahun="<?= (int) $item['tahun'] ?>">Lihat</button>
                              <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= (int) $item['id_kendaraan'] ?>">Edit</a>
                              <button
                                class="btn btn-sm btn-outline-danger"
                                type="button"
                                data-kendaraan-action="hapus"
                                data-bs-toggle="modal"
                                data-bs-target="#modalHapus"
                                data-id="<?= (int) $item['id_kendaraan'] ?>"
                                data-nama="<?= htmlspecialchars($item['merk'], ENT_QUOTES, 'UTF-8') ?>"
                                data-polisi="<?= htmlspecialchars($item['no_polisi'], ENT_QUOTES, 'UTF-8') ?>">Hapus</button>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                      <tr id="barisTidakDitemukan" class="d-none">
                        <td colspan="6" class="text-center text-body-secondary py-4">Data kendaraan tidak ditemukan.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
            <p id="statusKendaraan" class="visually-hidden" role="status" aria-live="polite"></p>
          </section>
        </div>
      </main>
    </div>
  </div>

  <div class="modal fade" id="modalKendaraan" tabindex="-1" aria-labelledby="judulModalKendaraan" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="post" action="../db/<?= $edit ? 'ubah_kendaraan.php' : 'tambah_kendaraan.php' ?>">
          <div class="modal-header">
            <h2 class="modal-title fs-5 fw-bold" id="judulModalKendaraan"><?= $edit ? 'Edit Kendaraan' : 'Tambah Kendaraan' ?></h2>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <?php if ($edit): ?>
              <input type="hidden" name="id" value="<?= (int) $edit['id_kendaraan'] ?>">
            <?php endif; ?>
            <div class="mb-3">
              <label for="nama" class="form-label">Nama Kendaraan</label>
              <input class="form-control" id="nama" name="nama" type="text" placeholder="Contoh: Honda Beat" maxlength="50" required value="<?= htmlspecialchars($edit['merk'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
              <label for="jenis" class="form-label">Jenis Kendaraan</label>
              <select class="form-select" id="jenis" name="jenis" required>
                <option value="">Pilih jenis kendaraan</option>
                <option value="Motor" <?= ($edit['tipe'] ?? '') === 'Motor' ? 'selected' : '' ?>>Motor</option>
                <option value="Mobil" <?= ($edit['tipe'] ?? '') === 'Mobil' ? 'selected' : '' ?>>Mobil</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="polisi" class="form-label">No. Polisi</label>
              <input class="form-control text-uppercase" id="polisi" name="polisi" type="text" placeholder="Contoh: B 1234 XYZ" maxlength="15" required value="<?= htmlspecialchars($edit['no_polisi'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div>
              <label for="tahun" class="form-label">Tahun</label>
              <input class="form-control" id="tahun" name="tahun" type="number" placeholder="Contoh: 2022" min="1901" max="2050" required value="<?= htmlspecialchars((string) ($edit['tahun'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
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

  <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="judulDetail" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title fs-5 fw-bold" id="judulDetail">Detail Kendaraan</h2>
          <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <dl class="modal-body row mb-0">
          <dt class="col-5">Nama Kendaraan</dt><dd class="col-7" id="detailNama"></dd>
          <dt class="col-5">Jenis</dt><dd class="col-7" id="detailJenis"></dd>
          <dt class="col-5">No. Polisi</dt><dd class="col-7" id="detailPolisi"></dd>
          <dt class="col-5">Tahun</dt><dd class="col-7 mb-0" id="detailTahun"></dd>
        </dl>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="post" action="../db/hapus_kendaraan.php" id="formHapus">
          <div class="modal-header">
            <h2 class="modal-title fs-5 fw-bold" id="judulHapus">Hapus Kendaraan</h2>
            <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id" id="kendaraanHapusId">
            <p>Anda yakin ingin menghapus data kendaraan berikut?</p>
            <div class="small text-body-secondary mb-1">Kendaraan yang akan dihapus</div>
            <div class="bg-body-tertiary border rounded px-3 py-2 mb-3" id="hapusRingkas"></div>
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
  <script src="../assets/js/kendaraan.js?v=<?= filemtime(__DIR__ . '/../assets/js/kendaraan.js') ?>"></script>
  <?php if ($edit): ?>
    <script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance(document.getElementById('modalKendaraan')).show());</script>
  <?php endif; ?>
</body>
</html>
