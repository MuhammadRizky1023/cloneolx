<?php
include 'config.php';
session_start();

$kategori_query = "SELECT * FROM categories ORDER BY name ASC LIMIT 6";
$kategori_result = $conn->query($kategori_query);

$ads_query = "
  SELECT ads.*, categories.name AS category_name, 
  (SELECT image_path FROM ad_images WHERE ad_id = ads.id LIMIT 1) AS main_image
  FROM ads
  JOIN categories ON ads.category_id = categories.id
  ORDER BY ads.created_at DESC
  LIMIT 8
";
$ads_result = $conn->query($ads_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KF OLX - Temukan Barang Bekas Berkualitas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background-color: #f8f9fa; }
    .hero {
      background: #f2f6f5;
      text-align: center;
      padding: 80px 20px;
    }
    .kategori-icon {
      font-size: 40px;
      color: #00a884;
    }
    .kategori-card { transition: transform .2s; }
    .kategori-card:hover { transform: scale(1.05); }
    .product-card img { height: 200px; object-fit: cover; }
    footer {
      background-color: #004d40;
      color: white;
      padding: 50px 0 20px;
    }
    footer h6 { font-weight: bold; margin-bottom: 15px; }
    footer a { color: #cfd8dc; text-decoration: none; }
    footer a:hover { text-decoration: underline; }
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


<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h2 class="fw-bold mb-3">Temukan Barang Bekas Berkualitas</h2>
    <p class="text-muted mb-4">Jual beli aman dan nyaman hanya di KF OLX</p>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <form method="GET" class="d-flex shadow-sm p-3 bg-white rounded">
          <input class="form-control me-2" type="text" name="q" placeholder="Cari barang, misalnya: iPhone 13">
          <select class="form-select me-2" name="kategori">
            <option value="">Semua Kategori</option>
            <?php 
              $catRes = $conn->query("SELECT * FROM categories ORDER BY name ASC");
              while($cat = $catRes->fetch_assoc()): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endwhile; ?>
          </select>
          <button class="btn btn-success">Cari</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Kategori Populer -->
<section class="py-5">
  <div class="container text-center">
    <h4 class="fw-bold mb-4">Kategori Populer</h4>
    <div class="row g-4">
      <?php while($cat = $kategori_result->fetch_assoc()): ?>
        <div class="col-6 col-md-2">
          <div class="card kategori-card p-3 shadow-sm">
            <i class="bi <?= htmlspecialchars($cat['icon'] ?: 'bi-box') ?> kategori-icon"></i>
            <p class="mt-2 mb-0"><?= htmlspecialchars($cat['name']) ?></p>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- Iklan Terbaru -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold">Iklan Terbaru</h4>
      <a href="#" class="text-decoration-none fw-semibold text-primary">Lihat Semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php if($ads_result->num_rows > 0): ?>
        <?php while($ad = $ads_result->fetch_assoc()): ?>
          <div class="col-6 col-md-3">
            <div class="card product-card shadow-sm border-0">
              <img src="uploads/<?= htmlspecialchars($ad['main_image'] ?? 'no-image.png') ?>" class="card-img-top" alt="Produk">
              <div class="card-body">
                <h6 class="card-title mb-2 text-truncate"><?= htmlspecialchars($ad['title']) ?></h6>
                <p class="fw-bold text-success mb-1">Rp <?= number_format($ad['price'],0,',','.') ?></p>
                <small class="text-muted"><?= htmlspecialchars($ad['location']) ?></small>
              </div>
              <a href="ad_detail.php?id=<?= $ad['id'] ?>" class="stretched-link"></a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center text-muted">Belum ada iklan yang ditampilkan.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container">
    <div class="row text-center text-md-start">
      <div class="col-md-3 mb-4">
        <h6>KF OLX</h6>
        <p>Platform jual beli barang bekas terpercaya dengan ribuan pengguna aktif setiap harinya.</p>
      </div>
      <div class="col-md-3 mb-4">
        <h6>Tentang Kami</h6>
        <ul class="list-unstyled">
          <li><a href="#">Tentang KF OLX</a></li>
          <li><a href="#">Karier</a></li>
          <li><a href="#">Blog</a></li>
        </ul>
      </div>
      <div class="col-md-3 mb-4">
        <h6>Bantuan</h6>
        <ul class="list-unstyled">
          <li><a href="#">Kebijakan Privasi</a></li>
          <li><a href="#">Syarat & Ketentuan</a></li>
          <li><a href="#">Pusat Bantuan</a></li>
        </ul>
      </div>
      <div class="col-md-3 mb-4">
        <h6>Download Aplikasi</h6>
        <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/5/5f/Available_on_the_App_Store_%28black%29_SVG.svg" width="120"></a><br>
        <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" width="130" class="mt-2"></a>
      </div>
    </div>
    <hr style="border-color: rgba(255,255,255,0.2);">
    <p class="text-center mb-0">© <?= date('Y') ?> KF OLX. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
