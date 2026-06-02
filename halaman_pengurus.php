<?php
session_start();

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'pengurus') {
    header('Location: index.php?pesan=belum_login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengurus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card dashboard">
        <h1>Dashboard Pengurus</h1>
        <p>Selamat datang, <?php echo htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8'); ?>.</p>
        <p>Username: <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></p>
        <a class="button" href="logout.php">Logout</a>
    </div>
</body>
</html>
