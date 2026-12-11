
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Cek login admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../pasien/login.php");
    exit;
}

$pesan = "";

// Tambah layanan
if (isset($_POST['tambah'])) {
    $nama = trim($_POST['nama_layanan']);
    $keterangan = trim($_POST['keterangan']);

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO layanan (nama_layanan, keterangan) VALUES (?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ss", $nama, $keterangan);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: layanan.php?status=tambah");
        exit;
    } else {
        $pesan = "Gagal menambahkan layanan.";
    }
}

// Edit layanan
if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $nama = trim($_POST['nama_layanan']);
    $keterangan = trim($_POST['keterangan']);

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE layanan SET nama_layanan=?, keterangan=? WHERE id=?"
    );
    mysqli_stmt_bind_param($stmt, "ssi", $nama, $keterangan, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: layanan.php?status=edit");
        exit;
    } else {
        $pesan = "Gagal mengubah layanan.";
    }
}

// Hapus layanan
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM layanan WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: layanan.php?status=hapus");
        exit;
    } else {
        $pesan = "Layanan tidak bisa dihapus. Mungkin sudah digunakan pada data antrian.";
    }
}

// Ambil data untuk diedit
$data_edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = mysqli_prepare($conn, "SELECT * FROM layanan WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $data_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// Ambil semua layanan
$query = mysqli_query($conn, "SELECT * FROM layanan ORDER BY id ASC");

$status = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Layanan Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            Sistem Antrian Online Klinik
        </a>
        <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">

    <a href="dashboard.php" class="btn btn-secondary mb-3">
        Kembali ke Dashboard
    </a>

    <h3 class="mb-4">Manajemen Layanan Klinik</h3>

    <?php if ($status == 'tambah'): ?>
        <div class="alert alert-success">Layanan berhasil ditambahkan.</div>
    <?php elseif ($status == 'edit'): ?>
        <div class="alert alert-success">Layanan berhasil diperbarui.</div>
    <?php elseif ($status == 'hapus'): ?>
        <div class="alert alert-success">Layanan berhasil dihapus.</div>
    <?php endif; ?>

    <?php if ($pesan): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <?= $data_edit ? 'Edit Layanan' : 'Tambah Layanan Baru' ?>
        </div>

        <div class="card-body">
            <form method="POST">
                <?php if ($data_edit): ?>
                    <input type="hidden" name="id"
                           value="<?= (int)$data_edit['id'] ?>">
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan"
                           class="form-control" required
                           value="<?= htmlspecialchars($data_edit['nama_layanan'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control"
                              rows="3" required><?= htmlspecialchars($data_edit['keterangan'] ?? '') ?></textarea>
                </div>

                <?php if ($data_edit): ?>
                    <button type="submit" name="edit" class="btn btn-warning">
                        Simpan Perubahan
                    </button>
                    <a href="layanan.php" class="btn btn-secondary">Batal</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn btn-primary">
                        Tambah Layanan
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            Daftar Layanan Klinik
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                            <td><?= htmlspecialchars($row['keterangan']) ?></td>
                            <td>
                                <a href="layanan.php?edit=<?= (int)$row['id'] ?>"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                    <input type="hidden" name="id"
                                           value="<?= (int)$row['id'] ?>">
                                    <button type="submit" name="hapus"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
