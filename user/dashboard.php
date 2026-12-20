<?php
session_start();
include '../db/koneksi.php';
date_default_timezone_set('Asia/Jakarta');

// Halaman ini hanya untuk pengguna yang sudah login
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];
$nama_pengguna = $_SESSION['nama'];

// 1. Total kendaraan milik pengguna
$q = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kendaraan WHERE id_pengguna = $id_pengguna");
$total_kendaraan = mysqli_fetch_assoc($q)['total'];

// 2. Total biaya servis semua kendaraan milik pengguna
$q = mysqli_query($koneksi, "SELECT COALESCE(SUM(s.biaya), 0) AS total
    FROM servis s JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
    WHERE k.id_pengguna = $id_pengguna");
$total_biaya = mysqli_fetch_assoc($q)['total'];

// 3. Servis terakhir (paling baru)
$q = mysqli_query($koneksi, "SELECT s.tanggal, j.nama_servis, k.merk, k.tipe
    FROM servis s
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
    JOIN jenis_servis j ON s.id_jenis = j.id_jenis
    WHERE k.id_pengguna = $id_pengguna
    ORDER BY s.tanggal DESC, s.id_servis DESC LIMIT 1");
$servis_terakhir = mysqli_fetch_assoc($q);

// 4. Servis terakhir per kendaraan
$daftar = array();
$q = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE id_pengguna = $id_pengguna ORDER BY id_kendaraan");
while ($k = mysqli_fetch_assoc($q)) {
    $id_k = (int) $k['id_kendaraan'];
    $q2 = mysqli_query($koneksi, "SELECT s.tanggal, s.kilometer, j.nama_servis, j.interval_km, j.interval_bulan
        FROM servis s JOIN jenis_servis j ON s.id_jenis = j.id_jenis
        WHERE s.id_kendaraan = $id_k
        ORDER BY s.tanggal DESC, s.id_servis DESC LIMIT 1");
    $k['servis'] = mysqli_fetch_assoc($q2);
    $daftar[] = $k;
}

// 5. Biaya servis per bulan pada tahun berjalan
$tahun = date('Y');
$biaya_bulan = array_fill(0, 12, 0);
$q = mysqli_query($koneksi, "SELECT MONTH(s.tanggal) AS bulan, SUM(s.biaya) AS total
    FROM servis s JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
    WHERE k.id_pengguna = $id_pengguna AND YEAR(s.tanggal) = $tahun
    GROUP BY MONTH(s.tanggal)");
while ($r = mysqli_fetch_assoc($q)) {
    $biaya_bulan[$r['bulan'] - 1] = (float) $r['total'];
}

// Helper format
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
function tanggal($tgl) {
    return date('d/m/Y', strtotime($tgl));
}
function pengingat($s) {
    if (!$s['interval_km'] && !$s['interval_bulan']) {
        return "Interval servis belum ditentukan";
    }
    $bagian = array();
    if ($s['interval_km']) {
        $bagian[] = number_format($s['kilometer'] + $s['interval_km'], 0, ',', '.') . " km";
    }
    if ($s['interval_bulan']) {
        $bagian[] = tanggal(date('Y-m-d', strtotime($s['tanggal'] . " +" . (int) $s['interval_bulan'] . " months")));
    }
    return "Servis berikutnya pada " . implode(" atau pada ", $bagian);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Servis Kendaraan Pribadi</title>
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
    <button class="btn btn-light border btn-sm px-3 py-2 user-name" type="button"><?php echo htmlspecialchars($nama_pengguna); ?></button>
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
        <li><a class="nav-link px-3 py-2 active" href="dashboard.php">Dashboard</a></li>
        <li class="small text-uppercase px-3 pt-2 text-white">Data Master</li>
        <li><a class="nav-link px-4 py-2" href="kendaraan.php">Kendaraan</a></li>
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
      <h1 class="fw-bold mb-1">Dashboard</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-4">
          <li class="breadcrumb-item"><a href="dashboard.php">Beranda</a></li>
          <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
      </nav>

      <!-- Kartu statistik -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body">
            <div class="small text-secondary">Total Kendaraan</div>
            <div class="display-6 fw-bold my-2"><?php echo $total_kendaraan; ?></div>
            <div class="small text-secondary">Terdaftar</div>
          </div></div>
        </div>
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body">
            <div class="small text-secondary">Total Biaya Servis</div>
            <div class="display-6 fw-bold my-2"><?php echo rupiah($total_biaya); ?></div>
            <div class="small text-secondary">Semua periode</div>
          </div></div>
        </div>
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body">
            <div class="small text-secondary">Servis Terakhir</div>
            <?php if ($servis_terakhir) { ?>
              <div class="display-6 fw-bold my-2"><?php echo tanggal($servis_terakhir['tanggal']); ?></div>
              <div class="small text-secondary"><?php echo htmlspecialchars($servis_terakhir['nama_servis'] . " - " . $servis_terakhir['merk'] . " " . $servis_terakhir['tipe']); ?></div>
            <?php } else { ?>
              <div class="display-6 fw-bold my-2">-</div>
              <div class="small text-secondary">Belum ada data servis</div>
            <?php } ?>
          </div></div>
        </div>
      </div>

      <!-- Servis terakhir per kendaraan -->
      <div class="card mb-4 overflow-hidden">
        <div class="card-body pb-2">
          <h2 class="h5 fw-bold mb-0">Servis Terakhir per Kendaraan</h2>
        </div>
        <div class="table-responsive">
          <table class="table table-borderless table-hover align-middle mb-0">
            <thead class="table-secondary">
              <tr><th class="ps-3">Kendaraan</th><th>Jenis Servis</th><th>Tanggal</th><th>Kilometer</th><th>Pengingat</th></tr>
            </thead>
            <tbody>
              <?php if (count($daftar) == 0) { ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada kendaraan.</td></tr>
              <?php } ?>
              <?php foreach ($daftar as $k) { ?>
                <tr>
                  <td class="ps-3"><?php echo htmlspecialchars($k['merk'] . " " . $k['tipe'] . " - " . $k['no_polisi']); ?></td>
                  <?php if ($k['servis']) { $s = $k['servis']; ?>
                    <td><?php echo htmlspecialchars($s['nama_servis']); ?></td>
                    <td><?php echo tanggal($s['tanggal']); ?></td>
                    <td><?php echo number_format($s['kilometer'], 0, ',', '.'); ?></td>
                    <td><?php echo pengingat($s); ?></td>
                  <?php } else { ?>
                    <td>—</td><td>—</td><td>—</td><td>Belum ada data servis</td>
                  <?php } ?>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Grafik -->
      <div class="card mb-4">
        <div class="card-body">
          <h2 class="h5 fw-bold mb-4">Grafik Biaya Servis per Bulan (<?php echo $tahun; ?>)</h2>
          <div style="height: 240px"><canvas id="chart"></canvas></div>
        </div>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    new Chart(document.getElementById("chart"), {
      type: "bar",
      data: {
        labels: ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"],
        datasets: [{
          label: "Biaya Servis",
          data: <?php echo json_encode($biaya_bulan); ?>,
          backgroundColor: "#c2410c",
          borderRadius: 2,
          maxBarThickness: 44
        }]
      },
      options: {
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: (c) => "Rp " + c.parsed.y.toLocaleString("id-ID") } }
        },
        scales: {
          y: { display: false, beginAtZero: true },
          x: { grid: { display: false } }
        }
      }
    });
  </script>
</body>
</html>
