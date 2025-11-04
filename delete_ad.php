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

// Hapus semua gambar iklan
$imgRes = $conn->query("SELECT image_path FROM ad_images WHERE ad_id = $ad_id");
while ($img = $imgRes->fetch_assoc()) {
  $file = "uploads/" . $img['image_path'];
  if (file_exists($file)) unlink($file);
}
$conn->query("DELETE FROM ad_images WHERE ad_id = $ad_id");

// Hapus iklan
$delete = $conn->prepare("DELETE FROM ads WHERE id = ? AND user_id = ?");
$delete->bind_param("ii", $ad_id, $user_id);
$delete->execute();

echo "<script>alert('Iklan berhasil dihapus!'); window.location='my_ads.php';</script>";
exit();
?>
