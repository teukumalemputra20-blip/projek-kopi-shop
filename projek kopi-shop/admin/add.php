<?php
session_start();
if (!isset($_SESSION['admin_logged'])) {
    header("Location: login.php");
    exit;
}
require __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $imageName = '';
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/img/" . $imageName);
    }

    mysqli_query($conn, "INSERT INTO products 
        (name, description, price, image, status)
        VALUES ('$name','$desc','$price','$imageName','$status')");

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="container">
    <h2>Tambah Produk</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Nama Produk</label>
        <input type="text" name="name" required>

        <label>Deskripsi</label>
        <textarea name="description"></textarea>

        <label>Harga</label>
        <input type="number" name="price" required>

        <label>Gambar</label>
        <input type="file" name="image">

        <label>Status</label>
        <select name="status">
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Nonaktif</option>
        </select>

        <button type="submit" class="btn">Simpan</button>
        <a href="dashboard.php" class="btn btn-danger">Batal</a>
    </form>
</div>

</body>
</html>
