
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Cek login admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../pasien/login.php");
    exit;
}

// Proses perubahan status
if (isset($_POST['ubah_status'])) {
    $id = (int) $_POST['id'];
    $status = $_POST['status'];

    $status_valid = ['menunggu', 'dipanggil', 'selesai'];

    if (in_array($status, $status_valid, true)) {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE antrian SET status = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "si", $status, $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: antrian.php?pesan=update");
            exit;
        }
    }

    $error = "Gagal mengubah status antrian.";
}

// Ambil data antrian
$sql = "SELECT
            a.id,
            a.tanggal,
            a.nomor_antrian,
            a.status,
            p.nama AS nama_pasien,
            d.nama_dokter,
            l.nama_layanan
        FROM antrian a
        LEFT JOIN pasien p ON a.pasien_id = p.id
        LEFT JOIN dokter d ON a.dokter_id = d.id
        LEFT JOIN layanan l ON a.layanan_id = l.id
        ORDER BY a.tanggal DESC, a.nomor_antrian ASC";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die("Gagal mengambil data antrian: " . mysqli_error($conn));
}

$total_antrian = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Antrian - Klinik Online</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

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

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar">
            <h4><i class="bi bi-hospital"></i> Klinik Online</h4>

            <a href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="data_pasien.php">
                <i class="bi bi-people"></i> Data Pasien
            </a>

            <a href="dokter.php">
                <i class="bi bi-person-badge"></i> Data Dokter
            </a>

            <a href="antrian.php" class="active">
                <i class="bi bi-card-list"></i> Data Antrian
            </a>

            <hr class="text-white">

            <a href="../logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

        <!-- KONTEN -->
        <div class="col-md-9 col-lg-10 main-content">

            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <h3 class="fw-bold">Data Antrian</h3>
                        <p class="text-secondary mb-0">
                            Daftar seluruh antrian pasien klinik.
                        </p>
                    </div>

                    <span class="badge bg-primary p-3">
                        Total Antrian: <?= $total_antrian ?>
                    </span>
                </div>

                <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'update'): ?>
                    <div class="alert alert-success">
                        Status antrian berhasil diperbarui.
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Antrian</th>
                                <th>Nama Pasien</th>
                                <th>Dokter</th>
                                <th>Layanan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if ($total_antrian > 0): ?>
                            <?php $no = 1; ?>

                            <?php while ($antrian = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <strong>
                                            A<?= str_pad(
                                                (string)$antrian['nomor_antrian'],
                                                3,
                                                '0',
                                                STR_PAD_LEFT
                                            ) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($antrian['nama_pasien'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($antrian['nama_dokter'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($antrian['nama_layanan'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($antrian['tanggal']) ?>
                                    </td>

                                    <td>
                                        <?php if ($antrian['status'] === 'menunggu'): ?>
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        <?php elseif ($antrian['status'] === 'dipanggil'): ?>
                                            <span class="badge bg-primary">Dipanggil</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Selesai</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <form method="POST">
                                            <input type="hidden" name="id"
                                                   value="<?= (int)$antrian['id'] ?>">

                                            <select name="status" class="form-select form-select-sm mb-2">
                                                <option value="menunggu"
                                                    <?= $antrian['status'] === 'menunggu' ? 'selected' : '' ?>>
                                                    Menunggu
                                                </option>

                                                <option value="dipanggil"
                                                    <?= $antrian['status'] === 'dipanggil' ? 'selected' : '' ?>>
                                                    Dipanggil
                                                </option>

                                                <option value="selesai"
                                                    <?= $antrian['status'] === 'selesai' ? 'selected' : '' ?>>
                                                    Selesai
                                                </option>
                                            </select>

                                            <button type="submit" name="ubah_status"
                                                    class="btn btn-primary btn-sm w-100">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-secondary p-4">
                                    Belum ada pasien yang mengambil antrian.
                                </td>
                            </tr>
                        <?php endif; ?>

                        </tbody>
                    </table>
                </div>

                <a href="dashboard.php" class="btn btn-secondary mt-3">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>

            </div>
        </div>
    </div>
</div>

</body>
</html>
