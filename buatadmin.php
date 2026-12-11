
<?php
// Memanggil koneksi database
require_once __DIR__ . '/../config/koneksi.php';

// Menyesuaikan nama variabel koneksi
if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}

// Memeriksa koneksi database
if (!isset($conn) || !$conn) {
    die("Koneksi database gagal. Periksa file config/koneksi.php");
}

// Data akun admin
$username = "admin";
$password = "Klinik123";
$nama = "Administrator";
$role = "admin";

// Membuat password terenkripsi
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Memeriksa apakah username sudah tersedia
$stmt = mysqli_prepare(
    $conn,
    "SELECT username FROM users WHERE username = ?"
);

if (!$stmt) {
    die("Gagal memeriksa tabel users: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Jika akun sudah ada, perbarui
if ($user) {

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE users
         SET password = ?, nama = ?, role = ?
         WHERE username = ?"
    );

    if (!$stmt) {
        die("Gagal memperbarui akun: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $password_hash,
        $nama,
        $role,
        $username
    );

    $pesan = "Akun admin berhasil diperbarui!";

// Jika akun belum ada, buat akun baru
} else {

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (username, password, nama, role)
         VALUES (?, ?, ?, ?)"
    );

    if (!$stmt) {
        die("Gagal membuat akun: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $username,
        $password_hash,
        $nama,
        $role
    );

    $pesan = "Akun admin berhasil dibuat!";
}

// Menjalankan proses
if (mysqli_stmt_execute($stmt)) {
    $berhasil = true;
} else {
    $berhasil = false;
    $pesan = "Terjadi kesalahan: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buat Akun Admin Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .card {
            max-width: 450px;
            margin: 100px auto;
            border: none;
            border-radius: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card shadow">

        <div class="card-body p-4 text-center">

            <h3 class="fw-bold mb-4">
                Pembuatan Akun Admin
            </h3>

            <?php if ($berhasil): ?>

                <div class="alert alert-success">
                    <?= htmlspecialchars($pesan) ?>
                </div>

                <p class="text-secondary">
                    Akun admin sudah siap digunakan.
                </p>

                <div class="text-start bg-light p-3 rounded">

                    <p>
                        <strong>Username:</strong>
                        admin
                    </p>

                    <p class="mb-0">
                        <strong>Password:</strong>
                        Klinik123
                    </p>

                </div>

                <a href="login.php"
                   class="btn btn-primary w-100 mt-3">
                    Login Admin
                </a>

            <?php else: ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan) ?>
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
