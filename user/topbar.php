<header class="navbar app-topbar bg-white border-bottom sticky-top">
  <div class="container-fluid gap-3">
    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
      <span aria-hidden="true">&#9776;</span>
    </button>
    <a class="d-flex align-items-center gap-2 text-decoration-none text-body fw-semibold" href="dashboard.php">
      <img src="../assets/logo/ikon-servisku.png" alt="Logo Servisku" width="36" height="36" class="rounded object-fit-cover">
      <span class="d-none d-sm-inline">Servis Kendaraan Pribadi</span>
    </a>
    <div class="dropdown ms-auto">
      <button class="btn btn-light d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <?= htmlspecialchars($penggunaAktif['nama'], ENT_QUOTES, 'UTF-8') ?>
      </button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</header>
