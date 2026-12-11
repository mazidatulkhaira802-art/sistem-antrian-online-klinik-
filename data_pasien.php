
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Memastikan hanya admin yang bisa membuka halaman ini
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../pasien/login.php");
    exit;
}

// Mengambil data pasien dari database
$query = mysqli_query(
    $conn,
    "SELECT * FROM pasien ORDER BY id DESC"
);

if (!$query) {
    die("Gagal mengambil data pasien: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pasien - Klinik Online</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            margin: 0;
            color: #263445;
        }

        header {
            background: #087f8c;
            color: white;
            padding: 18px 30px;
            font-size: 21px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        h2 {
            margin-top: 10px;
        }

        .back {
            color: #087f8c;
            text-decoration: none;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #087f8c;
            color: white;
        }

        tr:nth-child(even) {
            background: #f3f8f9;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<header>
    Sistem Antrian Online Klinik
</header>

<div class="container">

    <a class="back" href="dashboard.php">
        ← Kembali ke Dashboard
    </a>

    <h2>Data Pasien</h2>

    <p>Daftar Pasien Klinik</p>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pasien</th>
                    <th>NIK</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                </tr>
            </thead>

            <tbody>

                <?php if (mysqli_num_rows($query) > 0) { ?>

                    <?php
                    $no = 1;

                    while ($pasien = mysqli_fetch_assoc($query)) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= htmlspecialchars($pasien['nama'] ?? ''); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pasien['nik'] ?? ''); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pasien['no_hp'] ?? ''); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($pasien['alamat'] ?? ''); ?>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada data pasien.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
