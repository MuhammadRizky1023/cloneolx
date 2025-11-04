<?php
include 'config.php';
session_start();

if (!isset($_SESSION['loggedin'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Ambil semua iklan milik user
$query = "
  SELECT ads.*, categories.name AS category_name,
  (SELECT image_path FROM ad_images WHERE ad_id = ads.id LIMIT 1) AS main_image
  FROM ads
  JOIN categories ON ads.category_id = categories.id
  WHERE ads.user_id = $user_id
  ORDER BY ads.created_at DESC
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iklan Saya - KF OLX</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .navbar { background: white; }
    .product-card img { height: 180px; object-fit: cover; }
    .card { border: none; border-radius: 10px; transition: all .2s; }
    .card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
    .btn-edit { background-color: #00a884; color: white; }
    .btn-edit:hover { background-color: #008f74; color: white; }
    footer { background-color: #004d40; color: white; padding: 40px 0 15px; margin-top: 60px; }
  </style>
</head>
<body>

<!-- Navbar -->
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


<!-- Konten -->
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark">Iklan Saya</h4>
    <a href="post_ad.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Pasang Iklan Baru</a>
  </div>

  <div class="row g-4">
    <?php if ($result->num_rows > 0): ?>
      <?php while ($ad = $result->fetch_assoc()): ?>
        <div class="col-12 col-md-4 col-lg-3">
          <div class="card product-card">
            <img src="uploads/<?= htmlspecialchars($ad['main_image'] ?? 'no-image.png') ?>" class="card-img-top" alt="Gambar Iklan">
            <div class="card-body">
              <h6 class="card-title mb-1 text-truncate"><?= htmlspecialchars($ad['title']) ?></h6>
              <p class="fw-bold text-success mb-1">Rp <?= number_format($ad['price'],0,',','.') ?></p>
              <small class="text-muted d-block mb-2"><?= htmlspecialchars($ad['category_name']) ?> - <?= htmlspecialchars($ad['location']) ?></small>
              <div class="d-flex justify-content-between">
                <a href="edit_ad.php?id=<?= $ad['id'] ?>" class="btn btn-sm btn-edit"><i class="bi bi-pencil-square"></i> Edit</a>
                <a href="delete_ad.php?id=<?= $ad['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus iklan ini?')"><i class="bi bi-trash"></i> Hapus</a>
              </div>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="text-center py-5">
        <i class="bi bi-emoji-frown display-4 text-muted"></i>
        <p class="mt-3 text-muted">Kamu belum memasang iklan.</p>
        <a href="post_ad.php" class="btn btn-success mt-2">Pasang Iklan Pertama</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="container text-center">
    <p class="mb-0">&copy; <?= date('Y') ?> KF OLX. Semua hak dilindungi.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
