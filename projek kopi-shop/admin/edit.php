<?php
session_start();
if (!isset($_SESSION['admin_logged'])) {
    header("Location: login.php");
    exit;
}
require __DIR__ . '/../config/config.php';

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$p = mysqli_fetch_assoc($data);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $imageName = $p['image'];
    if (!empty($_FILES['image']['name'])) {
        if ($p['image'] && file_exists("../assets/img/".$p['image'])) {
            unlink("../assets/img/".$p['image']);
        }
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/img/" . $imageName);
    }

    mysqli_query($conn, "UPDATE products SET
        name='$name',
        description='$desc',
        price='$price',
        image='$imageName',
        status='$status'
        WHERE id='$id'");

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="container">
    <h2>Edit Produk</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Nama Produk</label>
        <input type="text" name="name" value="<?= $p['name'] ?>" required>

        <label>Deskripsi</label>
        <textarea name="description"><?= $p['description'] ?></textarea>

        <label>Harga</label>
        <input type="number" name="price" value="<?= $p['price'] ?>" required>

        <?php if ($p['image']): ?>
            <img src="../assets/img/<?= $p['image'] ?>" class="img-preview">
        <?php endif; ?>

        <label>Ganti Gambar</label>
        <input type="file" name="image">

        <label>Status</label>
        <select name="status">
            <option value="aktif" <?= $p['status']=='aktif'?'selected':'' ?>>Aktif</option>
            <option value="nonaktif" <?= $p['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
        </select>

        <button type="submit" class="btn">Update</button>
        <a href="dashboard.php" class="btn btn-danger">Batal</a>
    </form>
</div>

</body>
</html>
