<?php
include 'config.php';
session_start();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$ad_id = intval($_GET['id']);

// Ambil detail iklan
$sql = "SELECT ads.*, users.name AS seller_name, users.email AS seller_email, 
               categories.name AS category_name
        FROM ads
        JOIN users ON ads.user_id = users.id
        JOIN categories ON ads.category_id = categories.id
        WHERE ads.id = $ad_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<div class='container mt-5'><h3>Iklan tidak ditemukan.</h3></div>";
    exit;
}

$ad = $result->fetch_assoc();

// Ambil semua gambar iklan
$img_query = "SELECT image_path FROM ad_images WHERE ad_id = $ad_id";
$img_result = $conn->query($img_query);
$images = [];
while ($row = $img_result->fetch_assoc()) {
    $images[] = $row['image_path'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($ad['title']); ?> - OLX Clone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .ad-title { font-size: 1.8rem; font-weight: 600; }
    .price-tag { font-size: 1.5rem; color: #0d6efd; font-weight: bold; }
    .ad-image { border-radius: 10px; object-fit: cover; width: 100%; height: 400px; }
    .thumb-image { height: 80px; cursor: pointer; border-radius: 6px; object-fit: cover; }
    .seller-card { background: white; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="index.php"><i class="bi bi-shop"></i> OLX Clone</a>
    <div class="d-flex">
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="post_ad.php" class="btn btn-success me-2"><i class="bi bi-plus-circle"></i> Pasang Iklan</a>
        <a href="logout.php" class="btn btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline-primary me-2">Masuk</a>
        <a href="register.php" class="btn btn-primary">Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Detail Iklan -->
<div class="container my-5">
  <div class="row g-4">
    <!-- Gambar -->
    <div class="col-md-7">
      <div class="mb-3">
        <img id="mainImage" src="<?= !empty($images) ? $images[0] : 'https://via.placeholder.com/600x400'; ?>" class="ad-image shadow-sm" alt="Gambar Iklan">
      </div>
      <div class="d-flex gap-2">
        <?php foreach ($images as $img): ?>
          <img src="<?= $img; ?>" class="thumb-image border" onclick="document.getElementById('mainImage').src='<?= $img; ?>'">
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Detail -->
    <div class="col-md-5">
      <div class="seller-card p-4">
        <h2 class="ad-title mb-2"><?= htmlspecialchars($ad['title']); ?></h2>
        <p class="price-tag mb-3">Rp <?= number_format($ad['price'], 0, ',', '.'); ?></p>
        <p><i class="bi bi-geo-alt text-danger"></i> <?= htmlspecialchars($ad['location']); ?></p>
        <p><span class="badge bg-secondary"><i class="bi bi-tag"></i> <?= htmlspecialchars($ad['category_name']); ?></span></p>
        <hr>
        <h5>Deskripsi</h5>
        <p><?= nl2br(htmlspecialchars($ad['description'])); ?></p>
        <hr>
        <h5>Informasi Penjual</h5>
        <p><i class="bi bi-person-circle"></i> <?= htmlspecialchars($ad['seller_name']); ?><br>
           <i class="bi bi-envelope"></i> <?= htmlspecialchars($ad['seller_email']); ?></p>
        <a href="mailto:<?= htmlspecialchars($ad['seller_email']); ?>" class="btn btn-primary w-100 mt-3">
          <i class="bi bi-envelope-fill"></i> Hubungi Penjual
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-4 mt-5">
  <p class="mb-0">&copy; <?= date('Y'); ?> OLX Clone — Semua Hak Dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
