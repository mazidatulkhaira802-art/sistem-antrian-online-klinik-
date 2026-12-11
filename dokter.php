
<?php
// Memeriksa login admin
require_once __DIR__ . '/auth_admin.php';

// Koneksi database
require_once __DIR__ . '/../config/koneksi.php';

$error = "";

// Proses tambah dokter
if (isset($_POST['tambah'])) {
    $nama_dokter = trim($_POST['nama_dokter'] ?? '');
    $spesialis = trim($_POST['spesialis'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    if ($nama_dokter === "") {
        $error = "Nama dokter wajib diisi.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO dokter (nama_dokter, spesialis, no_hp)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $nama_dokter,
            $spesialis,
            $no_hp
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: dokter.php?pesan=tambah");
            exit;
        } else {
            $error = "Gagal menambahkan dokter.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Proses hapus dokter
if (isset($_POST['hapus'])) {
    $id = (int) ($_POST['id'] ?? 0);

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM dokter WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dokter.php?pesan=hapus");
        exit;
    } else {
        $error = "Dokter tidak dapat dihapus karena masih digunakan.";
    }

    mysqli_stmt_close($stmt);
}

// Mengambil data dokter
$query = mysqli_query(
    $conn,
    "SELECT * FROM dokter ORDER BY id DESC"
);

if (!$query) {
    die("Gagal mengambil data dokter: " . mysqli_error($conn));
}

$total_dokter = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Dokter - Klinik Online</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: #172554;
            min-height: 100vh;
            padding: 25px 15px;
        }

        .sidebar h4 {
            color: white;
            margin-bottom: 35px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #dbeafe;
            text-decoration: none;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .table th {
            background: #172554;
            color: white;
            white-space: nowrap;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 sidebar">

            <h4>
                <i class="bi bi-hospital"></i> Klinik Online
            </h4>

            <a href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="data_pasien.php">
                <i class="bi bi-people"></i> Data Pasien
            </a>

            <a href="dokter.php" class="active">
                <i class="bi bi-person-badge"></i> Data Dokter
            </a>

            <a href="antrian.php">
                <i class="bi bi-card-list"></i> Data Antrian
            </a>

            <hr class="text-white">

            <a href="../logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>

        </div>

        <div class="col-md-9 col-lg-10 main-content">

            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                    <div>
                        <h3 class="fw-bold">Data Dokter</h3>

                        <p class="text-secondary mb-0">
                            Daftar dokter yang tersedia di klinik.
                        </p>
                    </div>

                    <span class="badge bg-primary p-3">
                        Total Dokter: <?= $total_dokter ?>
                    </span>

                </div>

                <?php if (isset($_GET['pesan'])): ?>

                    <?php if ($_GET['pesan'] === 'tambah'): ?>
                        <div class="alert alert-success">
                            Dokter berhasil ditambahkan.
                        </div>

                    <?php elseif ($_GET['pesan'] === 'hapus'): ?>
                        <div class="alert alert-success">
                            Data dokter berhasil dihapus.
                        </div>
                    <?php endif; ?>

                <?php endif; ?>

                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <div class="card border-0 bg-light mb-4">

                    <div class="card-body">

                        <h5 class="fw-bold mb-3">
                            Tambah Dokter
                        </h5>

                        <form method="POST">

                            <div class="row">

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Nama Dokter</label>

                                    <input
                                        type="text"
                                        name="nama_dokter"
                                        class="form-control"
                                        maxlength="100"
                                        required
                                    >
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Spesialis</label>

                                    <input
                                        type="text"
                                        name="spesialis"
                                        class="form-control"
                                        maxlength="100"
                                    >
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Nomor HP</label>

                                    <input
                                        type="text"
                                        name="no_hp"
                                        class="form-control"
                                        maxlength="20"
                                    >
                                </div>

                            </div>

                            <button
                                type="submit"
                                name="tambah"
                                class="btn btn-primary"
                            >
                                <i class="bi bi-plus-circle"></i>
                                Tambah Dokter
                            </button>

                        </form>

                    </div>
                </div>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Dokter</th>
                                <th>Spesialis</th>
                                <th>Nomor HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if ($total_dokter > 0): ?>

                                <?php $no = 1; ?>

                                <?php while ($dokter = mysqli_fetch_assoc($query)): ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($dokter['nama_dokter']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($dokter['spesialis'] ?? '-') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($dokter['no_hp'] ?? '-') ?>
                                        </td>

                                        <td class="text-nowrap">

                                            <a
                                                href="edit_dokter.php?id=<?= (int)$dokter['id'] ?>"
                                                class="btn btn-warning btn-sm"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus dokter ini?')"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int)$dokter['id'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    name="hapus"
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                    Hapus
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-center p-4">
                                        Belum ada data dokter.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <a href="dashboard.php" class="btn btn-secondary mt-3">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Dashboard
                </a>

            </div>

        </div>

    </div>
</div>

</body>
</html>
