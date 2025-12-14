<?php
// public/product.php
require __DIR__ . '/../config/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$p = mysqli_fetch_assoc($res);
if (!$p) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($p['name']) ?> - Kopi Shop</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <div class="wrap">
    <a href="index.php">&larr; Kembali</a>
    <h2><?= htmlspecialchars($p['name']) ?></h2>
    <?php if (!empty($p['image']) && file_exists(__DIR__ . '/../assets/img/' . $p['image'])): ?>
      <img src="../assets/img/<?= htmlspecialchars($p['image']) ?>" style="max-width:300px;">
    <?php endif; ?>
    <p class="price">Rp <?= number_format($p['price']) ?></p>
    <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
  </div>
</body>
</html>
