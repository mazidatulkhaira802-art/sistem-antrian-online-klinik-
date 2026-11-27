<?php
require 'config.php';
$cek = $pdo->prepare("SELECT id FROM users WHERE email=?");
$cek->execute(['admin@klinik.com']);
if (!$cek->fetch()) {
    $stmt = $pdo->prepare("INSERT INTO users (nama,email,no_hp,password,role) VALUES (?,?,?,?, 'admin')");
    $stmt->execute(['Administrator','admin@klinik.com','081234567890',password_hash('admin123', PASSWORD_DEFAULT)]);
    $pesan = "Admin berhasil dibuat.";
} else {
    $pesan = "Akun admin sudah tersedia.";
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Setup Klinik</title><link rel="stylesheet" href="style.css"></head>
<body class="setup"><div class="auth-card"><h1>Setup Berhasil</h1><p><?= htmlspecialchars($pesan) ?></p><p>Email admin: <b>admin@klinik.com</b><br>Password: <b>admin123</b></p><a class="btn" href="index.php?page=login">Login sekarang</a><p class="muted">Demi keamanan, hapus file setup.php setelah berhasil digunakan.</p></div></body></html>
