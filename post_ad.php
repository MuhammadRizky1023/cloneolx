<?php
session_start();
require_once 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$message = "";

// === Proses Simpan Iklan === //
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $location = trim($_POST['location']);
    $category_id = $_POST['category_id'];

    // Validasi sederhana
    if (empty($title) || empty($price) || empty($category_id)) {
        $message = '<div class="alert alert-danger">Semua field wajib diisi.</div>';
    } else {
        // Simpan ke tabel ads
        $stmt = $conn->prepare("INSERT INTO ads (user_id, category_id, title, description, price, location) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissds", $user_id, $category_id, $title, $description, $price, $location);
        $stmt->execute();

        $ad_id = $stmt->insert_id; // ambil ID iklan baru
        $stmt->close();

        // === Upload gambar === //
        if (!empty($_FILES['images']['name'][0])) {
            $uploadDir = "uploads/";
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                $fileName = time() . "_" . basename($_FILES['images']['name'][$key]);
                $targetPath = $uploadDir . $fileName;

                // Simpan file ke folder uploads/
                if (move_uploaded_file($tmp_name, $targetPath)) {
                    $stmtImg = $conn->prepare("INSERT INTO ad_images (ad_id, image_path) VALUES (?, ?)");
                    $stmtImg->bind_param("is", $ad_id, $targetPath);
                    $stmtImg->execute();
                    $stmtImg->close();
                }
            }
        }

        $message = '<div class="alert alert-success">Iklan berhasil dipasang!</div>';
    }
}

// Ambil kategori dari database
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pasang Iklan | KF OLX</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8fafc; }
    .navbar { background-color: #fff; }
    .post-card {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .post-header {
      background-color: #004d40;
      color: white;
      padding: 15px;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
      text-align: center;
      font-weight: bold;
    }
    .btn-success {
      background-color: #004d40;
      border: none;
    }
    .btn-success:hover {
      background-color: #00695c;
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


<div class="post-card p-4">
  <div class="post-header">
    <i class="bi bi-plus-circle"></i> Pasang Iklan Baru
  </div>
  <div class="card-body p-4">

    <?= $message ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Judul Iklan</label>
        <input type="text" name="title" class="form-control" placeholder="Contoh: Laptop Asus ROG Murah" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Tulis detail produk..."></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Contoh: 2500000" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control" placeholder="Contoh: Jakarta Selatan" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
          <option value="">-- Pilih Kategori --</option>
          <?php while($row = $categories->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Upload Gambar</label>
        <input type="file" name="images[]" class="form-control" multiple accept="image/*">
        <small class="text-muted">Bisa upload lebih dari satu gambar.</small>
      </div>

      <button type="submit" class="btn btn-success w-100 mt-3">
        <i class="bi bi-cloud-upload"></i> Pasang Iklan
      </button>
    </form>
  </div>
</div>

</body>
</html>
<?php
session_start();
require_once 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$message = "";

// === Proses Simpan Iklan === //
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $location = trim($_POST['location']);
    $category_id = $_POST['category_id'];

    // Validasi sederhana
    if (empty($title) || empty($price) || empty($category_id)) {
        $message = '<div class="alert alert-danger">Semua field wajib diisi.</div>';
    } else {
        // Simpan ke tabel ads
        $stmt = $conn->prepare("INSERT INTO ads (user_id, category_id, title, description, price, location) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissds", $user_id, $category_id, $title, $description, $price, $location);
        $stmt->execute();

        $ad_id = $stmt->insert_id; // ambil ID iklan baru
        $stmt->close();

        // === Upload gambar === //
        if (!empty($_FILES['images']['name'][0])) {
            $uploadDir = "uploads/";
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                $fileName = time() . "_" . basename($_FILES['images']['name'][$key]);
                $targetPath = $uploadDir . $fileName;

                // Simpan file ke folder uploads/
                if (move_uploaded_file($tmp_name, $targetPath)) {
                    $stmtImg = $conn->prepare("INSERT INTO ad_images (ad_id, image_path) VALUES (?, ?)");
                    $stmtImg->bind_param("is", $ad_id, $targetPath);
                    $stmtImg->execute();
                    $stmtImg->close();
                }
            }
        }

        $message = '<div class="alert alert-success">Iklan berhasil dipasang!</div>';
    }
}

// Ambil kategori dari database
$categories = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pasang Iklan | KF OLX</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8fafc; }
    .navbar { background-color: #fff; }
    .post-card {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .post-header {
      background-color: #004d40;
      color: white;
      padding: 15px;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
      text-align: center;
      font-weight: bold;
    }
    .btn-success {
      background-color: #004d40;
      border: none;
    }
    .btn-success:hover {
      background-color: #00695c;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-success" href="index.php">KF OLX</a>
    <div class="d-flex">
      <a href="my_ads.php" class="btn btn-outline-success me-2">Iklan Saya</a>
      <a href="logout.php" class="btn btn-danger">Keluar</a>
    </div>
  </div>
</nav>

<div class="post-card p-4">
  <div class="post-header">
    <i class="bi bi-plus-circle"></i> Pasang Iklan Baru
  </div>
  <div class="card-body p-4">

    <?= $message ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Judul Iklan</label>
        <input type="text" name="title" class="form-control" placeholder="Contoh: Laptop Asus ROG Murah" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4" placeholder="Tulis detail produk..."></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" step="0.01" name="price" class="form-control" placeholder="Contoh: 2500000" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control" placeholder="Contoh: Jakarta Selatan" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
          <option value="">-- Pilih Kategori --</option>
          <?php while($row = $categories->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Upload Gambar</label>
        <input type="file" name="images[]" class="form-control" multiple accept="image/*">
        <small class="text-muted">Bisa upload lebih dari satu gambar.</small>
      </div>

      <button type="submit" class="btn btn-success w-100 mt-3">
        <i class="bi bi-cloud-upload"></i> Pasang Iklan
      </button>
    </form>
  </div>
</div>

</body>
</html>
