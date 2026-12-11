
<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../pasien/login.php");
    exit;
}

$tanggal = $_GET['tanggal'] ?? '';

$sql = "SELECT
            antrian.*,
            pasien.nama,
            dokter.nama_dokter,
            layanan.nama_layanan
        FROM antrian
        JOIN pasien ON antrian.pasien_id = pasien.id
        JOIN dokter ON antrian.dokter_id = dokter.id
        JOIN layanan ON antrian.layanan_id = layanan.id";

if ($tanggal !== '') {
    $sql .= " WHERE antrian.tanggal = ?";
}

$sql .= " ORDER BY antrian.tanggal DESC, antrian.nomor_antrian ASC";

if ($tanggal !== '') {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $tanggal);
    mysqli_stmt_execute($stmt);
    $data = mysqli_stmt_get_result($stmt);
} else {
    $data = mysqli_query($conn, $sql);
}

if (!$data) {
    die("Gagal mengambil laporan: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Antrian Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary no-print">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            Sistem Antrian Online Klinik
        </a>
        <a href="../logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-4">

    <div class="no-print mb-3">
        <a href="dashboard.php" class="btn btn-secondary">
            Kembali ke Dashboard
        </a>
    </div>

    <h3 class="fw-bold mb-3">Laporan Antrian Klinik</h3>

    <div class="card shadow-sm mb-4 no-print">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Filter Berdasarkan Tanggal</label>
                    <input type="date" name="tanggal" class="form-control"
                           value="<?= htmlspecialchars($tanggal) ?>">
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        Tampilkan
                    </button>

                    <a href="laporan.php" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <span>Data Riwayat Antrian</span>
        <button onclick="window.print()" class="btn btn-success">
            Cetak Laporan
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="text-center mb-4">
                <h4 class="fw-bold">SISTEM ANTRIAN ONLINE KLINIK</h4>
                <p>Laporan Riwayat Antrian Pasien</p>
                <hr>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nomor Antrian</th>
                            <th>Nama Pasien</th>
                            <th>Dokter</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($data) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nomor_antrian']) ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_layanan']) ?></td>
                                    <td><?= htmlspecialchars($row['tanggal']) ?></td>
                                    <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data antrian.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="text-end mt-5">
                <p>Padang, <?= date('d-m-Y') ?></p>
                <br><br>
                <p><strong>Administrator</strong></p>
            </div>

        </div>
    </div>

</div>

</body>
</html>
