<?php
session_start();
require_once 'config.php'; // koneksi ke database

$email = $password = "";
$error = "";

// === Proses Login === //
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
        $error = "Semua field wajib diisi.";
    } else {
        // Cek user dari database
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                // Login sukses
                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $id;
                $_SESSION["name"] = $name;

                header("Location: index.php");
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Email tidak terdaftar.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | KF OLX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background-color: #003f36;
        }
        .navbar-brand {
            color: #fff !important;
            font-weight: 600;
            font-size: 1.25rem;
        }
        .card {
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            border: none;
        }
        .btn-primary {
            background-color: #003f36;
            border: none;
            font-weight: 500;
        }
        .btn-primary:hover {
            background-color: #005347;
        }
        .form-label {
            font-weight: 500;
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


<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card p-4" style="width: 100%; max-width: 450px;">
        <h4 class="text-center text-white py-3 rounded" style="background-color:#003f36;">Masuk ke Akun Anda</h4>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center mt-3"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="mt-3">
            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" class="form-control" id="email" name="email"
                       placeholder="Masukkan email kamu" required value="<?= htmlspecialchars($email) ?>">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-2">Masuk Sekarang</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Belum punya akun? <a href="register.php" class="text-decoration-none" style="color:#005347;">Daftar di sini</a>
        </p>
    </div>
</div>

<footer>
    © <?= date('Y'); ?> KF OLX. All rights reserved.
</footer>

</body>
</html>
