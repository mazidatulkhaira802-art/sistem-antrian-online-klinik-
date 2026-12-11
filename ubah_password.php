
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../pasien/login.php");
    exit;
}

if (!isset($_SESSION['username'])) {
    die("Username admin tidak ditemukan. Silakan logout dan login kembali.");
}

$pesan = "";
$jenis_pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if (strlen($password_baru) < 8) {
        $pesan = "Password baru minimal 8 karakter.";
        $jenis_pesan = "danger";
    } elseif ($password_baru !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
        $jenis_pesan = "danger";
    } else {
        $username = $_SESSION['username'];

        $stmt = mysqli_prepare(
            $conn,
            "SELECT password FROM users WHERE username = ? AND role = 'admin'"
        );
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $admin = mysqli_fetch_assoc($hasil);

        if (!$admin || !password_verify($password_lama, $admin['password'])) {
            $pesan = "Password lama salah.";
            $jenis_pesan = "danger";
        } else {
            $hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);

            $update = mysqli_prepare(
                $conn,
                "UPDATE users SET password = ? WHERE username = ? AND role = 'admin'"
            );
            mysqli_stmt_bind_param($update, "ss", $hash_baru, $username);

            if (mysqli_stmt_execute($update)) {
                $pesan = "Password berhasil diubah. Silakan login kembali.";
                $jenis_pesan = "success";
            } else {
                $pesan = "Gagal mengubah password.";
                $jenis_pesan = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah Password Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white p-3">
                    <h4 class="mb-0">Ubah Password Admin</h4>
                </div>

                <div class="card-body p-4">

                    <?php if ($pesan !== ""): ?>
                        <div class="alert alert-<?php echo $jenis_pesan; ?>">
                            <?php echo htmlspecialchars($pesan); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <input type="password" name="password_lama"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password_baru"
                                   class="form-control" minlength="8" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="konfirmasi"
                                   class="form-control" minlength="8" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Simpan Password
                        </button>
                    </form>

                    <a href="dashboard.php" class="btn btn-secondary w-100 mt-3">
                        Kembali ke Dashboard
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
