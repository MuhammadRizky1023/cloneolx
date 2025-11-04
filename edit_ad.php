<?php
include 'config.php';
session_start();

if (!isset($_SESSION['loggedin'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];
$ad_id = $_GET['id'] ?? null;

if (!$ad_id) {
  header("Location: my_ads.php");
  exit();
}

// Ambil data iklan
$stmt = $conn->prepare("SELECT * FROM ads WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $ad_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "<script>alert('Iklan tidak ditemukan atau bukan milik Anda'); window.location='my_ads.php';</script>";
  exit();
}

$ad = $result->fetch_assoc();

// Ambil kategori
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $category_id = $_POST['category_id'];
  $price = $_POST['price'];
  $location = $_POST['location'];
  $description = $_POST['description'];

  // Update data iklan
  $update = $conn->prepare("UPDATE ads SET title=?, category_id=?, price=?, location=?, description=? WHERE id=? AND user_id=?");
  $update->bind_param("sidssii", $title, $category_id, $price, $location, $description, $ad_id, $user_id);
  $update->execute();

  // Upload gambar baru (opsional)
  if (!empty($_FILES['image']['name'])) {
    $targetDir = "uploads/";
    $fileName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
      $conn->query("INSERT INTO ad_images (ad_id, image_path) VALUES ($ad_id, '$fileName')");
    }
  }

  echo "<script>alert('Iklan berhasil diperbarui!'); window.location='my_ads.php';</script>";
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Iklan - KF OLX</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-success" href="index.php">KF OLX</a>
    <a href="my_ads.php" class="btn btn-outline-success">Kembali</a>
  </div>
</nav>

<div class="container py-5">
  <div class="card shadow-sm border-0 p-4">
    <h4 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> Edit Iklan</h4>

    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Judul Iklan</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($ad['title']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="category_id" class="form-select" required>
          <?php while($cat = $categories->fetch_assoc()): ?>
            <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $ad['category_id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cat['name']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price" class="form-control" value="<?= htmlspecialchars($ad['price']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($ad['location']) ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($ad['description']) ?></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Gambar Baru (Opsional)</label>
        <input type="file" name="image" class="form-control">
        <div class="mt-3">
          <img src="uploads/<?= htmlspecialchars($ad['main_image'] ?? 'no-image.png') ?>" alt="Gambar Saat Ini" width="120" class="rounded shadow-sm">
        </div>
      </div>

      <button type="submit" class="btn btn-success px-4">Perbarui Iklan</button>
    </form>
  </div>
</div>

</body>
</html>
