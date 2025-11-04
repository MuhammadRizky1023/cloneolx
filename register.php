<?php
include 'config.php';
session_start();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm = $_POST['confirm'];


  if (empty($name)) $errors['name'] = "Nama lengkap wajib diisi";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Format email tidak valid";
  if (strlen($password) < 8) $errors['password'] = "Password minimal 8 karakter";
  if ($password !== $confirm) $errors['confirm'] = "Konfirmasi password tidak cocok";

  if (empty($errors)) {
    $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
      $errors['email'] = "Email sudah terdaftar";
    } else {

      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $insert = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
      $insert->bind_param("sss", $name, $email, $hashed);
      $insert->execute();

      $_SESSION['success'] = "Akun berhasil dibuat, silakan login.";
      header("Location: login.php");
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun Baru | KF OLX</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8fafc; font-family: 'Poppins', sans-serif; }
    .navbar { background-color: #003f36; }
    .navbar-brand { color: #fff !important; font-weight: 600; }
    .register-card {
      max-width: 420px;
      margin: 60px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    }
    .register-header {
      background: #003f36;
      color: white;
      padding: 15px;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
      text-align: center;
      font-weight: 600;
    }
    .form-control:focus {
      border-color: #00a884;
      box-shadow: 0 0 0 0.2rem rgba(0,168,132,0.25);
    }
    .btn-success {
      background-color: #003f36;
      border: none;
    }
    .btn-success:hover {
      background-color: #005347;
    }
    .text-error {
      color: #dc3545;
      font-size: 0.875em;
    }
    footer {
      text-align: center;
      color: #777;
      padding: 20px 0;
      font-size: 14px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-success" href="index.php">KF OLX</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <!-- Menu Beranda -->
        <li class="nav-item me-3">
          <a class="nav-link fw-semibold" href="index.php">Beranda</a>
        </li>

        <!-- Tombol Pasang Iklan (tanpa session) -->
        <li class="nav-item me-3">
          <a class="nav-link fw-semibold text-success" href="post_ad.php">
            <i class="bi bi-plus-circle"></i> Pasang Iklan
          </a>
        </li>

        <!-- Jika sudah login -->
        <?php if(isset($_SESSION['loggedin'])): ?>
          <li class="nav-item me-3">
            <a class="nav-link fw-semibold" href="my_ads.php">Iklan Saya</a>
          </li>

          <li class="nav-item me-3">
            <span class="nav-link text-secondary">Halo, <?= htmlspecialchars($_SESSION['name']); ?></span>
          </li>

          <li class="nav-item">
            <a class="btn btn-outline-dark px-3" href="logout.php">Logout</a>
          </li>

        <!-- Jika belum login -->
        <?php else: ?>
          <li class="nav-item me-3">
            <a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Masuk</a>
          </li>

          <li class="nav-item">
            <a class="btn btn-success px-3" href="register.php">Daftar</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>


<div class="register-card">
  <div class="register-header">Buat Akun Baru</div>
  <div class="card-body p-4">
    <form method="POST" onsubmit="return validateForm()">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
        <?php if (isset($errors['name'])) echo "<div class='text-error'>{$errors['name']}</div>"; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        <?php if (isset($errors['email'])) echo "<div class='text-error'>{$errors['email']}</div>"; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" id="password" name="password" class="form-control">
        <div id="passwordHelp" class="text-error"><?= $errors['password'] ?? "Password minimal 8 karakter" ?></div>
      </div>

      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <div class="input-group">
          <input type="password" id="confirm" name="confirm" class="form-control">
          <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
            <i class="bi bi-eye"></i>
          </button>
        </div>
        <?php if (isset($errors['confirm'])) echo "<div class='text-error'>{$errors['confirm']}</div>"; ?>
      </div>

      <button type="submit" class="btn btn-success w-100">Daftar Sekarang</button>
    </form>

    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="login.php" class="text-success">Masuk di sini</a></p>
  </div>
</div>

<footer>
  © <?= date('Y'); ?> KF OLX. All rights reserved.
</footer>

<script>
function validateForm() {
  const pass = document.getElementById("password").value;
  const help = document.getElementById("passwordHelp");
  if (pass.length < 8) {
    help.style.color = "#dc3545";
    help.textContent = "Password minimal 8 karakter";
    return false;
  }
  return true;
}

function togglePassword() {
  const input = document.getElementById("confirm");
  const icon = event.currentTarget.querySelector("i");
  if (input.type === "password") {
    input.type = "text";
    icon.classList.replace("bi-eye", "bi-eye-slash");
  } else {
    input.type = "password";
    icon.classList.replace("bi-eye-slash", "bi-eye");
  }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

