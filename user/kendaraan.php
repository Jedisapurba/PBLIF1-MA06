<?php
session_start();
include '../db/koneksi.php';

// Halaman ini hanya untuk pengguna yang sudah login
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];
$nama_pengguna = $_SESSION['nama'];

function h($teks) {
    return htmlspecialchars($teks);
}
function sel($a, $b) {
    return $a == $b ? " selected" : "";
}

// Pesan sekali tampil (setelah redirect dari db/)
$flash = null;
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// ===== Daftar kendaraan (cari + filter jenis) =====
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : "";
$f_jenis = isset($_GET['jenis']) ? $_GET['jenis'] : "";

$sql = "SELECT * FROM kendaraan WHERE id_pengguna = $id_pengguna";
if ($cari != "") {
    $c = mysqli_real_escape_string($koneksi, $cari);
    $sql .= " AND (merk LIKE '%$c%' OR no_polisi LIKE '%$c%')";
}
if ($f_jenis == "Mobil" || $f_jenis == "Motor") {
    $sql .= " AND tipe = '$f_jenis'";
} else {
    $f_jenis = "";
}
$sql .= " ORDER BY id_kendaraan";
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
  <title>Data Kendaraan - Servis Kendaraan Pribadi</title>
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
        <li><a class="nav-link px-4 py-2 active" href="kendaraan.php">Kendaraan</a></li>
        <li><a class="nav-link px-4 py-2" href="jenis-servis.php">Jenis Servis</a></li>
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
      <h1 class="fw-bold mb-1">Data Kendaraan</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
          <li class="breadcrumb-item">Data Master</li>
          <li class="breadcrumb-item active" aria-current="page">Kendaraan</li>
        </ol>
      </nav>

      <?php if ($flash) { ?>
        <div class="alert alert-<?php echo $flash[0]; ?> alert-dismissible py-2">
          <?php echo h($flash[1]); ?>
          <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
      <?php } ?>

      <!-- Toolbar + filter (dikirim lewat GET) -->
      <form method="get" action="kendaraan.php">
        <div class="d-flex flex-wrap gap-2 mb-3">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">+ Tambah Data</button>
          <button type="button" class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#panel-filter">Filter</button>
          <input type="search" class="form-control w-auto search-field" name="cari" value="<?php echo h($cari); ?>" placeholder="Cari nama / plat...">
        </div>

        <div class="collapse<?php echo $f_jenis != "" ? " show" : ""; ?>" id="panel-filter">
          <div class="card mb-3"><div class="card-body">
            <label for="f-jenis" class="form-label fw-semibold">Jenis Kendaraan</label>
            <div class="d-flex flex-wrap gap-2">
              <select class="form-select w-auto filter-select" id="f-jenis" name="jenis">
                <option value="">Semua jenis</option>
                <option<?php echo sel($f_jenis, "Mobil"); ?>>Mobil</option>
                <option<?php echo sel($f_jenis, "Motor"); ?>>Motor</option>
              </select>
              <button type="submit" class="btn btn-primary">Terapkan</button>
              <a href="kendaraan.php" class="btn btn-outline-secondary">Reset filter</a>
            </div>
          </div></div>
        </div>
      </form>

      <!-- Tabel -->
      <div class="card overflow-hidden">
        <div class="table-responsive" style="max-height: 420px">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-3">No</th><th>Nama Kendaraan</th><th>Jenis</th><th>No. Polisi</th><th>Tahun</th><th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($daftar as $no => $d) { ?>
                <tr>
                  <td class="ps-3"><?php echo $no + 1; ?></td>
                  <td><?php echo h($d['merk']); ?></td>
                  <td><?php echo h($d['tipe']); ?></td>
                  <td><?php echo h($d['no_polisi']); ?></td>
                  <td><?php echo $d['tahun']; ?></td>
                  <td class="text-center">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#lihat-<?php echo $d['id_kendaraan']; ?>">Lihat</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#edit-<?php echo $d['id_kendaraan']; ?>">Edit</button>
                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapus-<?php echo $d['id_kendaraan']; ?>">Hapus</button>
                  </td>
                </tr>
              <?php } ?>
              <?php if (count($daftar) == 0) { ?>
                <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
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
      <form method="post" action="../db/tambah_kendaraan.php">
        <div class="modal-header">
          <h5 class="modal-title fw-semibold">Tambah Kendaraan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="t-nama" class="form-label">Nama Kendaraan</label>
            <input type="text" class="form-control" id="t-nama" name="nama" maxlength="50" required>
          </div>
          <div class="mb-3">
            <label for="t-jenis" class="form-label">Jenis Kendaraan</label>
            <select class="form-select" id="t-jenis" name="jenis" required>
              <option value="">Pilih jenis</option>
              <option>Mobil</option>
              <option>Motor</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="t-plat" class="form-label">No. Polisi</label>
            <input type="text" class="form-control" id="t-plat" name="plat" maxlength="15" required>
          </div>
          <div class="mb-3">
            <label for="t-tahun" class="form-label">Tahun</label>
            <input type="number" class="form-control" id="t-tahun" name="tahun" min="1901" max="2155" required>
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
  <?php foreach ($daftar as $d) { $id = $d['id_kendaraan']; ?>

  <div class="modal fade" id="lihat-<?php echo $id; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title fw-semibold">Detail Kendaraan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Nama Kendaraan</dt><dd class="col-sm-8 mb-1"><?php echo h($d['merk']); ?></dd>
          <dt class="col-sm-4">Jenis</dt><dd class="col-sm-8 mb-1"><?php echo h($d['tipe']); ?></dd>
          <dt class="col-sm-4">No. Polisi</dt><dd class="col-sm-8 mb-1"><?php echo h($d['no_polisi']); ?></dd>
          <dt class="col-sm-4">Tahun</dt><dd class="col-sm-8 mb-1"><?php echo $d['tahun']; ?></dd>
        </dl>
      </div>
    </div></div>
  </div>

  <div class="modal fade" id="edit-<?php echo $id; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form method="post" action="../db/edit_kendaraan.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="modal-header">
          <h5 class="modal-title fw-semibold">Edit Kendaraan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="e<?php echo $id; ?>-nama" class="form-label">Nama Kendaraan</label>
            <input type="text" class="form-control" id="e<?php echo $id; ?>-nama" name="nama" value="<?php echo h($d['merk']); ?>" maxlength="50" required>
          </div>
          <div class="mb-3">
            <label for="e<?php echo $id; ?>-jenis" class="form-label">Jenis Kendaraan</label>
            <select class="form-select" id="e<?php echo $id; ?>-jenis" name="jenis" required>
              <option value="">Pilih jenis</option>
              <option<?php echo sel($d['tipe'], "Mobil"); ?>>Mobil</option>
              <option<?php echo sel($d['tipe'], "Motor"); ?>>Motor</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="e<?php echo $id; ?>-plat" class="form-label">No. Polisi</label>
            <input type="text" class="form-control" id="e<?php echo $id; ?>-plat" name="plat" value="<?php echo h($d['no_polisi']); ?>" maxlength="15" required>
          </div>
          <div class="mb-3">
            <label for="e<?php echo $id; ?>-tahun" class="form-label">Tahun</label>
            <input type="number" class="form-control" id="e<?php echo $id; ?>-tahun" name="tahun" value="<?php echo $d['tahun']; ?>" min="1901" max="2155" required>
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
      <form method="post" action="../db/hapus_kendaraan.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="modal-header"><h5 class="modal-title fw-semibold">Hapus Kendaraan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <p>Anda yakin ingin menghapus data kendaraan berikut?</p>
          <div class="small text-secondary mb-1">Kendaraan yang akan dihapus</div>
          <div class="bg-body-tertiary border rounded p-2 px-3 mb-3"><?php echo h($d['merk'] . " — " . $d['no_polisi']); ?></div>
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
