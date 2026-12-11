
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Jika admin sudah login, langsung ke dashboard
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: ../admin/dashboard.php");
    exit;
}

$pesan = "";

// Proses login
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $pesan = "Username dan password wajib diisi.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT username, password, nama
             FROM users
             WHERE username = ? AND role = 'admin'
             LIMIT 1"
        );

        if (!$stmt) {
            die("Query login gagal: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($hasil);

        if ($user && password_verify($password, $user['password'])) {

            // Membuat sesi login admin
            session_regenerate_id(true);

            $_SESSION['admin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_admin'] = $user['nama'];

            header("Location: ../admin/dashboard.php");
            exit;

        } else {
            $pesan = "Username atau password salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Admin Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e8f0ff, #f8fbff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 18px;
        }

        .login-header {
            background: #0d6efd;
            color: white;
            padding: 25px;
            text-align: center;
            border-radius: 18px 18px 0 0;
        }

        .login-body {
            padding: 30px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card login-card shadow">

        <div class="login-header">
            <h3 class="mb-1">Klinik Online</h3>
            <p class="mb-0">Login Administrator</p>
        </div>

        <div class="login-body">

            <?php if ($pesan !== ""): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>

                <a href="../index.php" class="btn btn-outline-secondary w-100 mt-3">
                    Kembali ke Beranda
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
