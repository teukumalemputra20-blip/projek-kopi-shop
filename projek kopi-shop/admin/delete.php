<?php
// admin/delete.php
session_start();
if (!isset($_SESSION['admin_logged'])) { header("Location: login.php"); exit; }
require __DIR__ . '/../config/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT image FROM products WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
if ($row && !empty($row['image']) && file_exists(__DIR__ . '/../assets/img/' . $row['image'])) {
    unlink(__DIR__ . '/../assets/img/' . $row['image']);
}

$stmt2 = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt2, 'i', $id);
mysqli_stmt_execute($stmt2);

header("Location: dashboard.php");
exit;
