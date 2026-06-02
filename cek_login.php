<?php
session_start();
require 'koneksi.php';

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: index.php?pesan=kosong');
    exit;
}

$stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ? AND password = ? LIMIT 1");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    $_SESSION['level'] = strtolower($user['level']);
    $_SESSION['nama'] = $user['nama'];

    if ($_SESSION['level'] === 'admin') {
        header('Location: halaman_admin.php');
    } elseif ($_SESSION['level'] === 'pegawai') {
        header('Location: halaman_pegawai.php');
    } elseif ($_SESSION['level'] === 'pengurus') {
        header('Location: halaman_pengurus.php');
    }
    exit;
}

header('Location: index.php?pesan=gagal');
exit;