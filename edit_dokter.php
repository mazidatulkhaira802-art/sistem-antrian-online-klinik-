
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../pasien/login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dokter.php");
    exit;
}

$id = (int) $_GET['id'];
$error = "";

$stmt = mysqli_prepare($conn, "SELECT * FROM dokter WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$dokter = mysqli_fetch_assoc($result);

if (!$dokter) {
    die("Data dokter tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_dokter']);
    $spesialis = trim($_POST['spesialis']);
    $no_hp = trim($_POST['no_hp']);

    if ($nama === "") {
        $error = "Nama dokter wajib diisi.";
    } else {
        $update = mysqli_prepare(
            $conn,
            "UPDATE dokter SET nama_dokter = ?, spesialis = ?, no_hp = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($update, "sssi", $nama, $spesialis, $no_hp, $id);

        if (mysqli_stmt_execute($update)) {
            header("Location: dokter.php?pesan=edit");
            exit;
        } else {
            $error = "Gagal memperbarui data dokter.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="card shadow-sm p-4 mx-auto mt-5" style="max-width:700px">

        <h3 class="mb-3">Edit Data Dokter</h3>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Dokter</label>
                <input type="text" name="nama_dokter" class="form-control"
                       value="<?= htmlspecialchars($dokter['nama_dokter']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Spesialis</label>
                <input type="text" name="spesialis" class="form-control"
                       value="<?= htmlspecialchars($dokter['spesialis'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="text" name="no_hp" class="form-control"
                       value="<?= htmlspecialchars($dokter['no_hp'] ?? '') ?>">
            </div>

            <button type="submit" name="update" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="dokter.php" class="btn btn-secondary">Batal</a>
        </form>

    </div>
</div>

</body>
</html>
