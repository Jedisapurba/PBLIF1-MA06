<?php
session_start();
include '../db/koneksi.php';

// Halaman ini hanya untuk pengguna yang sudah login
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$nama_pengguna = $_SESSION['nama'];

function h($teks) {
    return htmlspecialchars($teks);
}
// Contoh hasil: "2.300 km / 25 bulan", "2.300 km", "25 bulan", atau "-"
function interval_teks($km, $bulan) {
    $bagian = array();
    if ($km) {
        $bagian[] = number_format($km, 0, ',', '.') . " km";
    }
    if ($bulan) {
        $bagian[] = $bulan . " bulan";
    }
    return count($bagian) > 0 ? implode(" / ", $bagian) : "-";
}

// Pesan sekali tampil (setelah redirect dari db/)
$flash = null;
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// ===== Daftar jenis servis (cari) =====
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : "";
$sql = "SELECT * FROM jenis_servis";
if ($cari != "") {
    $c = mysqli_real_escape_string($koneksi, $cari);
    $sql .= " WHERE nama_servis LIKE '%$c%'";
}
$sql .= " ORDER BY id_jenis";
$query = mysqli_query($koneksi, $sql);

$daftar = array();
while ($d = mysqli_fetch_assoc($query)) {
    $daftar[] = $d;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jenis Servis - Servis Kendaraan Pribadi</title>
  <link rel="icon" href="../assets/img/logo.svg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

  <!-- Topbar -->
  <header class="bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2">
    <a href="dashboard.php" class="d-flex align-items-center gap-2 text-decoration-none text-dark fw-semibold">
      <img src="../assets/img/logo.svg" alt="Logo" width="36" height="36" class="rounded-2">
      Servis Kendaraan Pribadi
    </a>
    <button class="btn btn-light border d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Buka navigasi">
      <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3 5h14M3 10h14M3 15h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
    </button>
    <button class="btn btn-light border btn-sm px-3 py-2 user-name" type="button"><?php echo h($nama_pengguna); ?></button>
  </header>

  <div class="d-flex flex-column flex-lg-row">
    <!-- Sidebar -->
    <aside class="sidebar offcanvas offcanvas-lg offcanvas-start flex-shrink-0 min-vh-100" id="appSidebar" tabindex="-1" aria-labelledby="appSidebarLabel">
      <div class="offcanvas-header d-lg-none">
        <h2 class="offcanvas-title h5 text-white mb-0" id="appSidebarLabel">Menu Navigasi</h2>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup navigasi"></button>
      </div>
      <div class="offcanvas-body p-2">
      <ul class="nav flex-column gap-1">
        <li><a class="nav-link px-3 py-2" href="dashboard.php">Dashboard</a></li>
        <li class="small text-uppercase px-3 pt-2 text-white">Data Master</li>
        <li><a class="nav-link px-4 py-2" href="kendaraan.php">Kendaraan</a></li>
        <li><a class="nav-link px-4 py-2 active" href="jenis-servis.php">Jenis Servis</a></li>
        <li class="small text-uppercase px-3 pt-2 text-white">Transaksi</li>
        <li><a class="nav-link px-4 py-2" href="servis.php">Servis Kendaraan</a></li>
        <li class="small text-uppercase px-3 pt-2 text-white">Laporan</li>
        <li><a class="nav-link px-4 py-2" href="laporan.php">Rekap Biaya</a></li>
        <li class="mt-3"><a class="nav-link px-3 py-2" href="../db/logout.php">Logout</a></li>
      </ul>
      </div>
    </aside>

    <!-- Konten -->
    <main class="flex-grow-1 px-3 px-lg-5 py-4">
      <h1 class="fw-bold mb-1">Jenis Servis</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
          <li class="breadcrumb-item">Data Master</li>
          <li class="breadcrumb-item active" aria-current="page">Jenis Servis</li>
        </ol>
      </nav>

      <?php if ($flash) { ?>
        <div class="alert alert-<?php echo $flash[0]; ?> alert-dismissible py-2">
          <?php echo h($flash[1]); ?>
          <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
      <?php } ?>

      <!-- Toolbar -->
      <form method="get" action="jenis-servis.php" class="d-flex flex-wrap gap-2 mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">+ Tambah Data</button>
        <input type="search" class="form-control w-auto search-field" name="cari" value="<?php echo h($cari); ?>" placeholder="Cari jenis servis...">
      </form>

      <!-- Tabel -->
      <div class="card overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-3">No</th><th>Nama Jenis Servis</th><th>Interval Km/Waktu</th><th>Keterangan</th><th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($daftar as $no => $d) { ?>
                <tr>
                  <td class="ps-3"><?php echo $no + 1; ?></td>
                  <td><?php echo h($d['nama_servis']); ?></td>
                  <td><?php echo h(interval_teks($d['interval_km'], $d['interval_bulan'])); ?></td>
                  <td><?php echo h($d['keterangan'] == "" ? "-" : $d['keterangan']); ?></td>
                  <td class="text-center">
                    <div class="btn-group btn-group-sm">
                      <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#lihat-<?php echo $d['id_jenis']; ?>">Lihat</button>
                      <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#edit-<?php echo $d['id_jenis']; ?>">Edit</button>
                      <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapus-<?php echo $d['id_jenis']; ?>">Hapus</button>
                    </div>
                  </td>
                </tr>
              <?php } ?>
              <?php if (count($daftar) == 0) { ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <!-- Modal Tambah -->
  <div class="modal fade" id="modal-tambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form method="post" action="../db/tambah_jenis_servis.php">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Jenis Servis</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="t-nama" class="form-label">Nama Jenis Servis</label>
            <input type="text" class="form-control" id="t-nama" name="nama" maxlength="100" required>
          </div>

          <h5 class="mt-4 mb-3 fw-normal">Interval Servis <small class="text-secondary fs-6">(isi minimal salah satu)</small></h5>
          <div class="row g-3 mb-3">
            <div class="col-6">
              <label for="t-km" class="form-label">Kilometer</label>
              <div class="input-group">
                <input type="number" class="form-control" id="t-km" name="km" min="1" max="9999999" placeholder="Contoh: 5000">
                <span class="input-group-text">km</span>
              </div>
            </div>
            <div class="col-6">
              <label for="t-bulan" class="form-label">Waktu</label>
              <div class="input-group">
                <input type="number" class="form-control" id="t-bulan" name="bulan" min="1" max="999" placeholder="Contoh: 6">
                <span class="input-group-text">bulan</span>
              </div>
            </div>
          </div>

          <div>
            <label for="t-ket" class="form-label">Keterangan</label>
            <textarea class="form-control" id="t-ket" name="ket" rows="3" maxlength="150" placeholder="Tambahkan keterangan (opsional)"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div></div>
  </div>

  <!-- Modal Lihat / Edit / Hapus: satu set untuk setiap baris -->
  <?php foreach ($daftar as $d) { $id = $d['id_jenis']; ?>

  <div class="modal fade" id="lihat-<?php echo $id; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Detail Jenis Servis</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Nama Jenis Servis</dt><dd class="col-sm-8 mb-1"><?php echo h($d['nama_servis']); ?></dd>
          <dt class="col-sm-4">Interval Km/Waktu</dt><dd class="col-sm-8 mb-1"><?php echo h(interval_teks($d['interval_km'], $d['interval_bulan'])); ?></dd>
          <dt class="col-sm-4">Keterangan</dt><dd class="col-sm-8 mb-1"><?php echo h($d['keterangan'] == "" ? "-" : $d['keterangan']); ?></dd>
        </dl>
      </div>
    </div></div>
  </div>

  <div class="modal fade" id="edit-<?php echo $id; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form method="post" action="../db/edit_jenis_servis.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="modal-header">
          <h5 class="modal-title">Edit Jenis Servis</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="e<?php echo $id; ?>-nama" class="form-label">Nama Jenis Servis</label>
            <input type="text" class="form-control" id="e<?php echo $id; ?>-nama" name="nama" value="<?php echo h($d['nama_servis']); ?>" maxlength="100" required>
          </div>

          <h5 class="mt-4 mb-3 fw-normal">Interval Servis <small class="text-secondary fs-6">(isi minimal salah satu)</small></h5>
          <div class="row g-3 mb-3">
            <div class="col-6">
              <label for="e<?php echo $id; ?>-km" class="form-label">Kilometer</label>
              <div class="input-group">
                <input type="number" class="form-control" id="e<?php echo $id; ?>-km" name="km" value="<?php echo $d['interval_km']; ?>" min="1" max="9999999" placeholder="Contoh: 5000">
                <span class="input-group-text">km</span>
              </div>
            </div>
            <div class="col-6">
              <label for="e<?php echo $id; ?>-bulan" class="form-label">Waktu</label>
              <div class="input-group">
                <input type="number" class="form-control" id="e<?php echo $id; ?>-bulan" name="bulan" value="<?php echo $d['interval_bulan']; ?>" min="1" max="999" placeholder="Contoh: 6">
                <span class="input-group-text">bulan</span>
              </div>
            </div>
          </div>

          <div>
            <label for="e<?php echo $id; ?>-ket" class="form-label">Keterangan</label>
            <textarea class="form-control" id="e<?php echo $id; ?>-ket" name="ket" rows="3" maxlength="150" placeholder="Tambahkan keterangan (opsional)"><?php echo h($d['keterangan']); ?></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div></div>
  </div>

  <div class="modal fade" id="hapus-<?php echo $id; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form method="post" action="../db/hapus_jenis_servis.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="modal-header"><h5 class="modal-title">Hapus Jenis Servis</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <p>Anda yakin ingin menghapus jenis servis berikut?</p>
          <div class="small text-secondary mb-1">Jenis servis yang akan dihapus</div>
          <div class="bg-body-tertiary border rounded p-2 px-3 mb-3"><?php echo h($d['nama_servis']); ?></div>
          <div class="small text-danger">Tindakan ini tidak dapat dibatalkan.</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </div>
      </form>
    </div></div>
  </div>

  <?php } ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
