<?php
session_start();
include 'db/koneksi.php';

$errors = array();
$nama = "";
$username = "";

if (isset($_POST['username'])) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama == "") {
        $errors['nama'] = "Nama lengkap wajib diisi.";
    }

    if ($username == "") {
        $errors['username'] = "Username wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id_pengguna FROM pengguna WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
            $errors['username'] = "Username sudah digunakan.";
        }
    }

    if ($password == "") {
        $errors['password'] = "Password wajib diisi.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password minimal 6 karakter.";
    }

    if ($konfirmasi == "") {
        $errors['konfirmasi'] = "Konfirmasi password wajib diisi.";
    } elseif ($password != $konfirmasi) {
        $errors['konfirmasi'] = "Konfirmasi password tidak sama.";
    }

    if (!isset($_POST['setuju'])) {
        $errors['setuju'] = "Anda harus menyetujui Syarat dan Ketentuan.";
    }

    if (count($errors) == 0) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO pengguna (nama, username, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $hash);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?daftar=1");
            exit;
        } else {
            $errors['umum'] = "Registrasi gagal. Silakan coba lagi.";
        }
    }
}

function kelas($errors, $field) {
    return isset($errors[$field]) ? " is-invalid" : "";
}
function pesan($errors, $field) {
    if (isset($errors[$field])) {
        echo '<div class="invalid-feedback">' . htmlspecialchars($errors[$field]) . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registrasi - Servis Kendaraan Pribadi</title>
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

        <h1 class="fw-bold display-6 mb-0">Registrasi</h1>
        <p class="text-secondary small mb-4">Buat akun baru untuk mulai mencatat servis kendaraan</p>

        <form method="post" action="register.php" novalidate>
          <div class="mb-3">
            <label for="nama" class="form-label fw-semibold">Nama Lengkap *</label>
            <input type="text" class="form-control py-2<?php echo kelas($errors, 'nama'); ?>" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda" value="<?php echo htmlspecialchars($nama); ?>" maxlength="100">
            <?php pesan($errors, 'nama'); ?>
          </div>
          <div class="mb-3">
            <label for="username" class="form-label fw-semibold">Username *</label>
            <input type="text" class="form-control py-2<?php echo kelas($errors, 'username'); ?>" id="username" name="username" placeholder="Masukkan username" value="<?php echo htmlspecialchars($username); ?>" maxlength="100">
            <?php pesan($errors, 'username'); ?>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password *</label>
            <input type="password" class="form-control py-2<?php echo kelas($errors, 'password'); ?>" id="password" name="password" placeholder="Masukkan password">
            <?php pesan($errors, 'password'); ?>
          </div>
          <div class="mb-3">
            <label for="konfirmasi" class="form-label fw-semibold">Konfirmasi Password *</label>
            <input type="password" class="form-control py-2<?php echo kelas($errors, 'konfirmasi'); ?>" id="konfirmasi" name="konfirmasi" placeholder="Masukkan kembali password">
            <?php pesan($errors, 'konfirmasi'); ?>
          </div>
          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input<?php echo kelas($errors, 'setuju'); ?>" type="checkbox" id="setuju" name="setuju"<?php echo isset($_POST['setuju']) ? ' checked' : ''; ?>>
              <label class="form-check-label small" for="setuju">Saya setuju dengan Syarat dan Ketentuan</label>
              <?php pesan($errors, 'setuju'); ?>
            </div>
          </div>
          <?php if (isset($errors['umum'])) { ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($errors['umum']); ?></div>
          <?php } ?>
          <button type="submit" class="btn btn-primary w-100 py-2">Daftar</button>
        </form>

        <hr class="my-4">
        <p class="text-center mb-0">Sudah punya akun? <a href="index.php">Login</a></p>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
