<?php
session_start();
if (isset($_SESSION['admin_logged'])) {
    header("Location: dashboard.php");
    exit;
}
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <?php if ($error): ?>
        <div class="alert">Username atau password salah</div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Login</button>
    </form>
</div>

</body>
</html>
