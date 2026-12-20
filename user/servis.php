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
function tanggal($tgl) {
    return date('d/m/Y', strtotime($tgl));
}
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
function tanggal_valid($tgl) {
    $d = DateTime::createFromFormat('Y-m-d', $tgl);
    return $d && $d->format('Y-m-d') == $tgl;
}

// Data untuk dropdown: kendaraan milik pengguna dan semua jenis servis
$daftar_kendaraan = array();
$q = mysqli_query($koneksi, "SELECT id_kendaraan, merk, no_polisi FROM kendaraan WHERE id_pengguna = $id_pengguna ORDER BY merk");
while ($r = mysqli_fetch_assoc($q)) {
    $daftar_kendaraan[$r['id_kendaraan']] = $r['merk'] . " (" . $r['no_polisi'] . ")";
}
$daftar_jenis = array();
$q = mysqli_query($koneksi, "SELECT id_jenis, nama_servis FROM jenis_servis ORDER BY nama_servis");
while ($r = mysqli_fetch_assoc($q)) {
    $daftar_jenis[$r['id_jenis']] = $r['nama_servis'];
}

// Membuat <option> dari array id => label
function opsi($daftar, $terpilih) {
    $html = "";
    foreach ($daftar as $id => $label) {
        $sel = ($id == $terpilih) ? " selected" : "";
        $html .= '<option value="' . $id . '"' . $sel . '>' . h($label) . '</option>';
    }
    return $html;
}

// Pesan sekali tampil (setelah redirect dari db/)
$flash = null;
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// ===== Filter daftar servis (GET) =====
$f_kendaraan = isset($_GET['kendaraan']) ? (int) $_GET['kendaraan'] : 0;
$f_jenis = isset($_GET['jenis']) ? (int) $_GET['jenis'] : 0;
$f_bengkel = isset($_GET['bengkel']) ? trim($_GET['bengkel']) : "";
$f_tanggal = (isset($_GET['tanggal']) && tanggal_valid($_GET['tanggal'])) ? $_GET['tanggal'] : "";

$sql = "SELECT s.*, k.merk, k.no_polisi, j.nama_servis
    FROM servis s
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
    JOIN jenis_servis j ON s.id_jenis = j.id_jenis
    WHERE k.id_pengguna = $id_pengguna";
if ($f_kendaraan > 0) {
    $sql .= " AND s.id_kendaraan = $f_kendaraan";
}
if ($f_jenis > 0) {
    $sql .= " AND s.id_jenis = $f_jenis";
}
if ($f_bengkel != "") {
    $b = mysqli_real_escape_string($koneksi, $f_bengkel);
    $sql .= " AND s.bengkel LIKE '%$b%'";
}
if ($f_tanggal != "") {
    $sql .= " AND s.tanggal = '$f_tanggal'";
}
$sql .= " ORDER BY s.tanggal DESC, s.id_servis DESC";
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
  <title>Servis Kendaraan - Servis Kendaraan Pribadi</title>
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
        <li><a class="nav-link px-4 py-2" href="jenis-servis.php">Jenis Servis</a></li>
        <li class="small text-uppercase px-3 pt-2 text-white">Transaksi</li>
        <li><a class="nav-link px-4 py-2 active" href="servis.php">Servis Kendaraan</a></li>
        <li class="small text-uppercase px-3 pt-2 text-white">Laporan</li>
        <li><a class="nav-link px-4 py-2" href="laporan.php">Rekap Biaya</a></li>
        <li class="mt-3"><a class="nav-link px-3 py-2" href="../db/logout.php">Logout</a></li>
      </ul>
      </div>
    </aside>

    <!-- Konten -->
    <main class="flex-grow-1 px-3 px-lg-5 py-4">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
        <div>
          <h1 class="fw-bold mb-1">Servis Kendaraan</h1>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
              <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
              <li class="breadcrumb-item">Transaksi</li>
              <li class="breadcrumb-item active" aria-current="page">Servis Kendaraan</li>
            </ol>
          </nav>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-tambah">+ Tambah Data</button>
      </div>

      <?php if ($flash) { ?>
        <div class="alert alert-<?php echo $flash[0]; ?> alert-dismissible py-2">
          <?php echo h($flash[1]); ?>
          <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
      <?php } ?>

      <!-- Filter (dikirim lewat GET) -->
      <form method="get" action="servis.php">
        <div class="card mb-3"><div class="card-body">
          <h2 class="h6 fw-bold mb-3">Filter Servis Kendaraan</h2>
          <div class="row g-3">
            <div class="col-md">
              <label for="f-kendaraan" class="form-label fw-semibold">Kendaraan</label>
              <select class="form-select" id="f-kendaraan" name="kendaraan">
                <option value="">Semua kendaraan</option>
                <?php echo opsi($daftar_kendaraan, $f_kendaraan); ?>
              </select>
            </div>
            <div class="col-md">
              <label for="f-jenis" class="form-label fw-semibold">Jenis Servis</label>
              <select class="form-select" id="f-jenis" name="jenis">
                <option value="">Semua jenis servis</option>
                <?php echo opsi($daftar_jenis, $f_jenis); ?>
              </select>
            </div>
            <div class="col-md">
              <label for="f-bengkel" class="form-label fw-semibold">Bengkel</label>
              <input type="text" class="form-control" id="f-bengkel" name="bengkel" value="<?php echo h($f_bengkel); ?>" placeholder="Cari bengkel...">
            </div>
            <div class="col-md">
              <label for="f-tanggal" class="form-label fw-semibold">Tanggal</label>
              <input type="date" class="form-control" id="f-tanggal" name="tanggal" value="<?php echo h($f_tanggal); ?>">
            </div>
          </div>
          <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Cari / Filter</button>
            <a href="servis.php" class="btn btn-outline-secondary">Reset</a>
          </div>
        </div></div>
      </form>

      <!-- Daftar -->
      <div class="card"><div class="card-body">
        <h2 class="h6 fw-bold mb-3">Daftar Servis Kendaraan</h2>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr><th>Tanggal</th><th>Kendaraan</th><th>Jenis Servis</th><th>Bengkel</th><th>Kilometer</th><th>Biaya</th><th>Catatan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              <?php foreach ($daftar as $d) { ?>
                <tr>
                  <td><?php echo tanggal($d['tanggal']); ?></td>
                  <td><?php echo h($d['merk'] . " (" . $d['no_polisi'] . ")"); ?></td>
                  <td><?php echo h($d['nama_servis']); ?></td>
                  <td><?php echo h($d['bengkel'] == "" ? "-" : $d['bengkel']); ?></td>
                  <td><?php echo number_format($d['kilometer'], 0, ',', '.'); ?></td>
                  <td><?php echo rupiah($d['biaya']); ?></td>
                  <td><?php echo h($d['catatan']); ?></td>
                  <td>
                    <div class="btn-group btn-group-sm">
                      <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#lihat-<?php echo $d['id_servis']; ?>">Lihat</button>
                      <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#edit-<?php echo $d['id_servis']; ?>">Edit</button>
                      <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#hapus-<?php echo $d['id_servis']; ?>">Hapus</button>
                    </div>
                  </td>
                </tr>
              <?php } ?>
              <?php if (count($daftar) == 0) { ?>
                <tr><td colspan="8" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div></div>
    </main>
  </div>

  <!-- Modal Tambah -->
  <div class="modal fade" id="modal-tambah" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
      <form method="post" action="../db/tambah_servis.php">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Servis Kendaraan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p class="small text-secondary">Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>
          <div class="row g-3">
            <div class="col-md-6">
              <label for="t-tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="t-tanggal" name="tanggal" required>
            </div>
            <div class="col-md-6">
              <label for="t-kendaraan" class="form-label fw-semibold">Kendaraan <span class="text-danger">*</span></label>
              <select class="form-select" id="t-kendaraan" name="kendaraan" required>
                <option value="">Pilih kendaraan</option>
                <?php echo opsi($daftar_kendaraan, ""); ?>
              </select>
            </div>
            <div class="col-md-6">
              <label for="t-jenis" class="form-label fw-semibold">Jenis Servis <span class="text-danger">*</span></label>
              <select class="form-select" id="t-jenis" name="jenis" required>
                <option value="">Pilih jenis servis</option>
                <?php echo opsi($daftar_jenis, ""); ?>
              </select>
            </div>
            <div class="col-md-6">
              <label for="t-bengkel" class="form-label fw-semibold">Bengkel</label>
              <input type="text" class="form-control" id="t-bengkel" name="bengkel" maxlength="100" placeholder="Nama bengkel...">
            </div>
            <div class="col-md-6">
              <label for="t-km" class="form-label fw-semibold">Kilometer <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="t-km" name="km" min="1" max="9999999" placeholder="Contoh: 15200" required>
            </div>
            <div class="col-md-6">
              <label for="t-biaya" class="form-label fw-semibold">Biaya (Rp) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="t-biaya" name="biaya" min="1" step="0.01" placeholder="Contoh: 65000" required>
            </div>
            <div class="col-12">
              <label for="t-catatan" class="form-label fw-semibold">Catatan</label>
              <textarea class="form-control" id="t-catatan" name="catatan" rows="3" placeholder="Catatan servis (opsional)"></textarea>
            </div>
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
  <?php foreach ($daftar as $d) { $id = $d['id_servis']; $label_k = $d['merk'] . " (" . $d['no_polisi'] . ")"; ?>

  <div class="modal fade" id="lihat-<?php echo $id; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Detail Servis Kendaraan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Tanggal</dt><dd class="col-sm-8 mb-2"><?php echo tanggal($d['tanggal']); ?></dd>
          <dt class="col-sm-4">Kendaraan</dt><dd class="col-sm-8 mb-2"><?php echo h($label_k); ?></dd>
          <dt class="col-sm-4">Jenis Servis</dt><dd class="col-sm-8 mb-2"><?php echo h($d['nama_servis']); ?></dd>
          <dt class="col-sm-4">Bengkel</dt><dd class="col-sm-8 mb-2"><?php echo h($d['bengkel'] == "" ? "-" : $d['bengkel']); ?></dd>
          <dt class="col-sm-4">Kilometer</dt><dd class="col-sm-8 mb-2"><?php echo number_format($d['kilometer'], 0, ',', '.'); ?></dd>
          <dt class="col-sm-4">Biaya</dt><dd class="col-sm-8 mb-2"><?php echo rupiah($d['biaya']); ?></dd>
          <dt class="col-sm-4">Catatan</dt><dd class="col-sm-8 mb-2"><?php echo h($d['catatan'] == "" ? "-" : $d['catatan']); ?></dd>
        </dl>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button></div>
    </div></div>
  </div>

  <div class="modal fade" id="edit-<?php echo $id; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
      <form method="post" action="../db/edit_servis.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="modal-header">
          <h5 class="modal-title">Edit Servis Kendaraan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p class="small text-secondary">Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>
          <div class="row g-3">
            <div class="col-md-6">
              <label for="e<?php echo $id; ?>-tanggal" class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
              <input type="date" class="form-control" id="e<?php echo $id; ?>-tanggal" name="tanggal" value="<?php echo $d['tanggal']; ?>" required>
            </div>
            <div class="col-md-6">
              <label for="e<?php echo $id; ?>-kendaraan" class="form-label fw-semibold">Kendaraan <span class="text-danger">*</span></label>
              <select class="form-select" id="e<?php echo $id; ?>-kendaraan" name="kendaraan" required>
                <option value="">Pilih kendaraan</option>
                <?php echo opsi($daftar_kendaraan, $d['id_kendaraan']); ?>
              </select>
            </div>
            <div class="col-md-6">
              <label for="e<?php echo $id; ?>-jenis" class="form-label fw-semibold">Jenis Servis <span class="text-danger">*</span></label>
              <select class="form-select" id="e<?php echo $id; ?>-jenis" name="jenis" required>
                <option value="">Pilih jenis servis</option>
                <?php echo opsi($daftar_jenis, $d['id_jenis']); ?>
              </select>
            </div>
            <div class="col-md-6">
              <label for="e<?php echo $id; ?>-bengkel" class="form-label fw-semibold">Bengkel</label>
              <input type="text" class="form-control" id="e<?php echo $id; ?>-bengkel" name="bengkel" value="<?php echo h($d['bengkel']); ?>" maxlength="100" placeholder="Nama bengkel...">
            </div>
            <div class="col-md-6">
              <label for="e<?php echo $id; ?>-km" class="form-label fw-semibold">Kilometer <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="e<?php echo $id; ?>-km" name="km" value="<?php echo $d['kilometer']; ?>" min="1" max="9999999" required>
            </div>
            <div class="col-md-6">
              <label for="e<?php echo $id; ?>-biaya" class="form-label fw-semibold">Biaya (Rp) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="e<?php echo $id; ?>-biaya" name="biaya" value="<?php echo $d['biaya']; ?>" min="1" step="0.01" required>
            </div>
            <div class="col-12">
              <label for="e<?php echo $id; ?>-catatan" class="form-label fw-semibold">Catatan</label>
              <textarea class="form-control" id="e<?php echo $id; ?>-catatan" name="catatan" rows="3" placeholder="Catatan servis (opsional)"><?php echo h($d['catatan']); ?></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div></div>
  </div>

  <div class="modal fade" id="hapus-<?php echo $id; ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
      <form method="post" action="../db/hapus_servis.php">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="modal-header"><h5 class="modal-title">Hapus Servis Kendaraan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <p>Anda yakin ingin menghapus data servis kendaraan berikut?</p>
          <div class="small text-secondary mb-1">Data servis kendaraan yang akan dihapus</div>
          <div class="bg-body-tertiary border rounded p-2 px-3 mb-3"><?php echo h($d['nama_servis'] . " — " . $label_k . " — " . tanggal($d['tanggal'])); ?></div>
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
