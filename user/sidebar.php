<aside id="sidebar" class="app-sidebar offcanvas-lg offcanvas-start text-bg-dark" tabindex="-1" aria-labelledby="judulMenu">
  <div class="offcanvas-header d-lg-none">
    <h2 class="offcanvas-title fs-5" id="judulMenu">Menu</h2>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
  </div>
  <nav class="offcanvas-body d-block ps-2 pe-0 py-2" aria-label="Menu utama">
    <ul class="nav flex-column">
      <li><a class="nav-link<?= $menuAktif === 'dashboard' ? ' active' : '' ?>" href="dashboard.php"<?= $menuAktif === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a></li>
      <li class="nav-heading">Data Master</li>
      <li><a class="nav-link sub<?= $menuAktif === 'kendaraan' ? ' active' : '' ?>" href="kendaraan.php"<?= $menuAktif === 'kendaraan' ? ' aria-current="page"' : '' ?>>Kendaraan</a></li>
      <li><a class="nav-link sub<?= $menuAktif === 'jenis_sevis' ? ' active' : '' ?>" href="jenis_sevis.php"<?= $menuAktif === 'jenis_sevis' ? ' aria-current="page"' : '' ?>>Jenis Servis</a></li>
      <li class="nav-heading">Transaksi</li>
      <li><a class="nav-link sub<?= $menuAktif === 'servis' ? ' active' : '' ?>" href="servis.php"<?= $menuAktif === 'servis' ? ' aria-current="page"' : '' ?>>Servis Kendaraan</a></li>
      <li class="nav-heading">Laporan</li>
      <li><a class="nav-link sub<?= $menuAktif === 'rekap' ? ' active' : '' ?>" href="rekap.php"<?= $menuAktif === 'rekap' ? ' aria-current="page"' : '' ?>>Rekap Biaya</a></li>
      <li class="mt-3"><a class="nav-link" href="../logout.php">Logout</a></li>
    </ul>
  </nav>
</aside>
