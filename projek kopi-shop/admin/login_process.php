<?php
// admin/login_process.php
session_start();
require __DIR__ . '/../config/config.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = mysqli_prepare($conn, "SELECT id, password FROM admins WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($res);
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['admin_logged'] = $user['id'];
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
