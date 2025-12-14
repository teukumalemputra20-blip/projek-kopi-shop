<?php
// public/index.php
require __DIR__ . '/../config/config.php';

$res = mysqli_query($conn, "SELECT * FROM products WHERE status='aktif' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Kopi Shop - Beranda</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <div class="wrap">
    <header>
      <h1>Kopi Shop</h1>
      <nav><a href="../admin/login.php">Admin</a></nav>
    </header>

    <main>
      <h2>Produk Kopi</h2>
      <div class="grid">
        <?php while ($p = mysqli_fetch_assoc($res)): ?>
          <div class="card">
            <?php if (!empty($p['image']) && file_exists(__DIR__ . '/../assets/img/' . $p['image'])): ?>
              <img src="../assets/img/<?= htmlspecialchars($p['image']) ?>" alt="" />
            <?php else: ?>
              <div class="noimg">No Image</div>
            <?php endif; ?>

            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p class="price">Rp <?= number_format($p['price'],0,',','.') ?></p>
            <p class="desc"><?= nl2br(htmlspecialchars(substr($p['description'],0,120))) ?>...</p>
            <a class="btn" href="product.php?id=<?= $p['id'] ?>">Lihat</a>
          </div>
        <?php endwhile; ?>
      </div>
    </main>

    <footer>
      <p>&copy; <?= date('Y') ?> Kopi Shop</p>
    </footer>
  </div>
</body>
</html>
