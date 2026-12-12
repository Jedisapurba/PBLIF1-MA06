<?php
session_start();
include 'db/koneksi.php';

if (isset($_SESSION['id_pengguna'])) {
    header("Location: user/dashboard.php");
    exit;
}

$error = "";
$username = "";

if (isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT id_pengguna, nama, password FROM pengguna WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $query = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {
        $_SESSION['id_pengguna'] = $data['id_pengguna'];
        $_SESSION['nama'] = $data['nama'];
        header("Location: user/dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Servis Kendaraan Pribadi</title>
  <link rel="icon" href="assets/img/logo.svg">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
  <main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <div class="card shadow-sm w-100" style="max-width: 500px">
      <div class="card-body p-4 p-md-5">
        <img src="assets/img/logo.svg" alt="Logo" width="70" height="70" class="d-block mx-auto mb-3 rounded-4">
        <p class="text-center fw-bold fs-5 mx-auto mb-4" style="max-width: 260px">Aplikasi Pencatatan Servis Kendaraan Pribadi</p>
        <hr class="mb-4">

        <h1 class="fw-bold display-6 mb-0">Login</h1>
        <p class="text-secondary mb-4">Masuk untuk mengakses akun Anda</p>

        <?php if (isset($_GET['daftar'])) { ?>
          <div class="alert alert-success py-2">Registrasi berhasil. Silakan login.</div>
        <?php } ?>
        <?php if ($error != "") { ?>
          <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="post" action="index.php">
          <div class="mb-3">
            <label for="username" class="form-label fw-semibold">Username</label>
            <input type="text" class="form-control py-2" id="username" name="username" placeholder="Masukkan username Anda" value="<?php echo htmlspecialchars($username); ?>" required>
          </div>
          <div class="mb-4">
            <label for="password" class="form-label fw-semibold">Password</label>
            <div class="input-group">
              <input type="password" class="form-control py-2" id="password" name="password" placeholder="Masukkan password Anda" required>
              <button class="btn btn-outline-secondary" type="button" id="toggle">Tampilkan</button>
            </div>
          </div>
          <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
        </form>

        <hr class="my-4">
        <p class="text-center mb-0">Belum punya akun? <a href="register.php">Registrasi</a></p>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const pw = document.getElementById('password');
    document.getElementById('toggle').onclick = (e) => {
      const show = pw.type === 'password';
      pw.type = show ? 'text' : 'password';
      e.target.textContent = show ? 'Sembunyikan' : 'Tampilkan';
    };
  </script>
</body>
</html>
