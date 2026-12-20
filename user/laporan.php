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
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
function tanggal_valid($tgl) {
    $d = DateTime::createFromFormat('Y-m-d', $tgl);
    return $d && $d->format('Y-m-d') == $tgl;
}
function opsi($daftar, $terpilih) {
    $html = "";
    foreach ($daftar as $id => $label) {
        $sel = ($id == $terpilih) ? " selected" : "";
        $html .= '<option value="' . $id . '"' . $sel . '>' . h($label) . '</option>';
    }
    return $html;
}
// Dropdown filter: kendaraan milik pengguna dan semua jenis servis
$daftar_kendaraan = array();
$q = mysqli_query($koneksi, "SELECT id_kendaraan, merk, no_polisi FROM kendaraan WHERE id_pengguna = $id_pengguna ORDER BY merk");
while ($r = mysqli_fetch_assoc($q)) {
    $daftar_kendaraan[$r['id_kendaraan']] = $r['merk'] . " - " . $r['no_polisi'];
}
$daftar_jenis = array();
$q = mysqli_query($koneksi, "SELECT id_jenis, nama_servis FROM jenis_servis ORDER BY nama_servis");
while ($r = mysqli_fetch_assoc($q)) {
    $daftar_jenis[$r['id_jenis']] = $r['nama_servis'];
}

// Filter (GET)
$f_tanggal = (isset($_GET['tanggal']) && tanggal_valid($_GET['tanggal'])) ? $_GET['tanggal'] : "";
$f_kendaraan = isset($_GET['kendaraan']) ? (int) $_GET['kendaraan'] : 0;
$f_jenis = isset($_GET['jenis']) ? (int) $_GET['jenis'] : 0;

$where = "k.id_pengguna = $id_pengguna";
if ($f_tanggal != "") {
    $where .= " AND s.tanggal = '$f_tanggal'";
}
if ($f_kendaraan > 0) {
    $where .= " AND s.id_kendaraan = $f_kendaraan";
}
if ($f_jenis > 0) {
    $where .= " AND s.id_jenis = $f_jenis";
}
$dari = "FROM servis s JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan JOIN jenis_servis j ON s.id_jenis = j.id_jenis WHERE $where";

// Ringkasan
$r = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml, IFNULL(SUM(s.biaya), 0) AS total $dari"));
$total_servis = (int) $r['jml'];
$total_biaya = $r['total'];

// Rekap per bulan dan kendaraan
$rekap_kendaraan = array();
$q = mysqli_query($koneksi, "SELECT s.tanggal, k.merk, k.no_polisi, COUNT(*) AS jml, SUM(s.biaya) AS total
    $dari GROUP BY s.tanggal, k.id_kendaraan ORDER BY s.tanggal DESC, k.merk");
while ($d = mysqli_fetch_assoc($q)) {
    $rekap_kendaraan[] = $d;
}

// Rekap per jenis servis
$rekap_jenis = array();
$q = mysqli_query($koneksi, "SELECT j.nama_servis, COUNT(*) AS jml, SUM(s.biaya) AS total
    $dari GROUP BY j.id_jenis ORDER BY total DESC");
while ($d = mysqli_fetch_assoc($q)) {
    $rekap_jenis[] = $d;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan Biaya Servis - Servis Kendaraan Pribadi</title>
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
        <li><a class="nav-link px-4 py-2" href="servis.php">Servis Kendaraan</a></li>
        <li class="small text-uppercase px-3 pt-2 text-white">Laporan</li>
        <li><a class="nav-link px-4 py-2 active" href="laporan.php">Rekap Biaya</a></li>
        <li class="mt-3"><a class="nav-link px-3 py-2" href="../db/logout.php">Logout</a></li>
      </ul>
      </div>
    </aside>

    <!-- Konten -->
    <main class="flex-grow-1 px-3 py-4">
      <div class="mx-auto" style="max-width: 1200px">
        <h1 class="fw-bold mb-1">Laporan Biaya Servis</h1>
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Laporan</li>
          </ol>
        </nav>

        <!-- Filter (dikirim lewat GET) -->
        <form method="get" action="laporan.php">
          <div class="card mb-3"><div class="card-body">
            <h2 class="h6 fw-bold mb-3">Filter Laporan</h2>
            <div class="row g-3">
              <div class="col-md-3">
                <label for="f-tanggal" class="form-label fw-semibold">Tanggal</label>
                <input type="date" class="form-control" id="f-tanggal" name="tanggal" value="<?php echo h($f_tanggal); ?>">
              </div>
              <div class="col-md-3">
                <label for="f-kendaraan" class="form-label fw-semibold">Kendaraan</label>
                <select class="form-select" id="f-kendaraan" name="kendaraan">
                  <option value="">Semua</option>
                  <?php echo opsi($daftar_kendaraan, $f_kendaraan); ?>
                </select>
              </div>
              <div class="col-md-3">
                <label for="f-jenis" class="form-label fw-semibold">Jenis Servis</label>
                <select class="form-select" id="f-jenis" name="jenis">
                  <option value="">Semua</option>
                  <?php echo opsi($daftar_jenis, $f_jenis); ?>
                </select>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-3">
              <button type="submit" class="btn btn-primary">Tampilkan</button>
              <button type="submit" formaction="../db/export_laporan.php" class="btn btn-success">Export PDF</button>
              <a href="laporan.php" class="btn btn-outline-secondary">Reset</a>
            </div>
          </div></div>
        </form>

        <!-- Ringkasan -->
        <div class="row g-3 mb-3">
          <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
              <div class="small text-secondary">Total Biaya</div>
              <div class="fs-2 fw-bold"><?php echo rupiah($total_biaya); ?></div>
            </div></div>
          </div>
          <div class="col-md-4">
            <div class="card h-100"><div class="card-body">
              <div class="small text-secondary">Jumlah Servis</div>
              <div class="fs-2 fw-bold"><?php echo $total_servis; ?> kali</div>
            </div></div>
          </div>
        </div>

        <!-- Rekap -->
        <div class="row g-3">
          <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
              <h2 class="h6 fw-bold mb-3">Rekap per Kendaraan</h2>
              <div class="table-responsive">
                <table class="table align-middle mb-0">
                  <thead class="table-light"><tr><th>Tanggal</th><th>Kendaraan</th><th>Jml Servis</th><th>Total Biaya</th></tr></thead>
                  <tbody>
                    <?php foreach ($rekap_kendaraan as $d) { ?>
                      <tr>
                        <td><?php echo date('d/m/Y', strtotime($d['tanggal'])); ?></td>
                        <td><?php echo h($d['merk'] . " - " . $d['no_polisi']); ?></td>
                        <td><?php echo $d['jml']; ?></td>
                        <td><?php echo rupiah($d['total']); ?></td>
                      </tr>
                    <?php } ?>
                    <tr class="row-total fw-bold"><td>Total</td><td></td><td><?php echo $total_servis; ?></td><td><?php echo rupiah($total_biaya); ?></td></tr>
                  </tbody>
                </table>
              </div>
            </div></div>
          </div>
          <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
              <h2 class="h6 fw-bold mb-3">Rekap per Jenis Servis</h2>
              <div class="table-responsive">
                <table class="table align-middle mb-0">
                  <thead class="table-light"><tr><th>Jenis Servis</th><th>Jumlah</th><th>Total Biaya</th></tr></thead>
                  <tbody>
                    <?php foreach ($rekap_jenis as $d) { ?>
                      <tr>
                        <td><?php echo h($d['nama_servis']); ?></td>
                        <td><?php echo $d['jml']; ?></td>
                        <td><?php echo rupiah($d['total']); ?></td>
                      </tr>
                    <?php } ?>
                    <tr class="row-total fw-bold"><td>Total</td><td><?php echo $total_servis; ?></td><td><?php echo rupiah($total_biaya); ?></td></tr>
                  </tbody>
                </table>
              </div>
            </div></div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
