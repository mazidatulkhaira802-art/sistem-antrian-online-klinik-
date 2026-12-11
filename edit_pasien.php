
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Cek login admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../pasien/login.php");
    exit;
}

// Cek ID pasien
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: data_pasien.php");
    exit;
}

$id = (int) $_GET['id'];
$error = "";

// Ambil data pasien
$stmt = mysqli_prepare($conn, "SELECT * FROM pasien WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$pasien = mysqli_fetch_assoc($result);

if (!$pasien) {
    die("Data pasien tidak ditemukan.");
}

// Proses update
if (isset($_POST['update'])) {
    $nama = trim($_POST['nama']);
    $nik = trim($_POST['nik']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    if ($nama === "" || $nik === "" || $no_hp === "" || $alamat === "") {
        $error = "Semua kolom harus diisi.";
    } else {
        $update = mysqli_prepare(
            $conn,
            "UPDATE pasien SET nama = ?, nik = ?, no_hp = ?, alamat = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "ssssi",
            $nama,
            $nik,
            $no_hp,
            $alamat,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            header("Location: data_pasien.php?pesan=edit");
            exit;
        } else {
            $error = "Gagal memperbarui data pasien.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Pasien - Klinik Online</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .form-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 750px;
            margin: 50px auto;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }
    </style>
</head>

<body>

<div class="container">
    <div class="form-card">

        <h3 class="fw-bold mb-2">Edit Data Pasien</h3>
        <p class="text-secondary">Silakan ubah informasi pasien.</p>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= htmlspecialchars($pasien['nama']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">NIK</label>
                <input type="text" name="nik" class="form-control"
                       value="<?= htmlspecialchars($pasien['nik'] ?? '') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="no_hp" class="form-control"
                       value="<?= htmlspecialchars($pasien['no_hp']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars($pasien['alamat']) ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="data_pasien.php" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>
</div>

</body>
</html>
