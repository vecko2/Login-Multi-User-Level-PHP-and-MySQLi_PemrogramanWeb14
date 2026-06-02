<?php
session_start();

if (isset($_SESSION['level'])) {
	$level = strtolower((string) $_SESSION['level']);
	if ($level === 'admin') {
		header('Location: halaman_admin.php');
		exit;
	}
	if ($level === 'pegawai') {
		header('Location: halaman_pegawai.php');
		exit;
	}
	if ($level === 'pengurus') {
		header('Location: halaman_pengurus.php');
		exit;
	}
}

$pesan = isset($_GET['pesan']) ? (string) $_GET['pesan'] : '';
$pesan_text = '';
if ($pesan === 'gagal') {
	$pesan_text = 'Login gagal. Username atau password salah.';
} elseif ($pesan === 'logout') {
	$pesan_text = 'Anda sudah logout.';
} elseif ($pesan === 'belum_login') {
	$pesan_text = 'Silakan login terlebih dahulu.';
} elseif ($pesan === 'kosong') {
	$pesan_text = 'Username dan password wajib diisi.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Multi User</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="card">
		<h1>Login</h1>
		<?php if ($pesan_text !== '') { ?>
			<div class="notice"><?php echo htmlspecialchars($pesan_text, ENT_QUOTES, 'UTF-8'); ?></div>
		<?php } ?>
		<form action="cek_login.php" method="post">
			<label class="field">
				<span>Username</span>
				<input type="text" name="username" required autocomplete="username">
			</label>
			<label class="field">
				<span>Password</span>
				<input type="password" name="password" required autocomplete="current-password">
			</label>
			<button type="submit">Masuk</button>
		</form>
		<div class="hint">Level yang didukung: Admin, Pegawai, Pengurus.</div>
	</div>
</body>
</html>
