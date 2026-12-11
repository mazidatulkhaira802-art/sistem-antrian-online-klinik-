
<?php
require_once __DIR__ . '/config/koneksi.php';

$hasil = [];
$error = "";
$dicari = false;

if (isset($_POST['cek'])) {
    $nik = trim($_POST['nik']);
    $no_hp = trim($_POST['no_hp']);

    $dicari = true;

    $sql = "SELECT
                p.nama,
                a.nomor_antrian,
                a.tanggal,
                a.status,
                d.nama_dokter,
                l.nama_layanan
            FROM pasien p
            INNER JOIN antrian a ON p.id = a.pasien_id
            LEFT JOIN dokter d ON a.dokter_id = d.id
            LEFT JOIN layanan l ON a.layanan_id = l.id
            WHERE p.nik = ? AND p.no_hp = ?
            ORDER BY a.tanggal DESC, a.id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $nik, $no_hp);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        $hasil[] = $row;
    }

    if (empty($hasil)) {
        $error = "Data antrian tidak ditemukan. Periksa kembali NIK dan nomor HP.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cek Antrian - Klinik Online</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #172554;
        }

        .main-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-top: 50px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .judul {
            color: #172554;
            font-weight: bold;
        }

        .nomor {
            font-size: 35px;
            font-weight: bold;
            color: #2563eb;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-hospital"></i> Klinik Online
        </a>
    </div>
</nav>

<div class="container">

    <div class="main-card mx-auto" style="max-width: 750px">

        <div class="text-center mb-4">
            <h2 class="judul">Cek Status Antrian</h2>
            <p class="text-secondary">
                Masukkan NIK dan nomor HP untuk melihat status antrian.
            </p>
        </div>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nomor NIK</label>
                <input type="text"
                       name="nik"
                       class="form-control"
                       maxlength="20"
                       required
                       value="<?= htmlspecialchars($_POST['nik'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="text"
                       name="no_hp"
                       class="form-control"
                       maxlength="20"
                       required
                       value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>">
            </div>

            <button type="submit" name="cek" class="btn btn-primary w-100">
                <i class="bi bi-search"></i> Cek Antrian
            </button>

        </form>

        <?php if ($error !== ""): ?>
            <div class="alert alert-danger mt-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($hasil)): ?>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">Hasil Pencarian Antrian</h5>

            <?php foreach ($hasil as $data): ?>

                <div class="border rounded-3 p-3 mb-3">

                    <div class="text-center mb-3">
                        <div class="text-secondary">Nomor Antrian</div>

                        <div class="nomor">
                            A<?= str_pad(
                                (string)$data['nomor_antrian'],
                                3,
                                '0',
                                STR_PAD_LEFT
                            ) ?>
                        </div>

                        <?php if ($data['status'] === 'menunggu'): ?>
                            <span class="badge bg-warning text-dark">
                                Menunggu
                            </span>
                        <?php elseif ($data['status'] === 'dipanggil'): ?>
                            <span class="badge bg-primary">
                                Dipanggil
                            </span>
                        <?php else: ?>
                            <span class="badge bg-success">
                                Selesai
                            </span>
                        <?php endif; ?>
                    </div>

                    <hr>

                    <p>
                        <strong>Nama Pasien:</strong>
                        <?= htmlspecialchars($data['nama']) ?>
                    </p>

                    <p>
                        <strong>Dokter:</strong>
                        <?= htmlspecialchars($data['nama_dokter'] ?? '-') ?>
                    </p>

                    <p>
                        <strong>Layanan:</strong>
                        <?= htmlspecialchars($data['nama_layanan'] ?? '-') ?>
                    </p>

                    <p class="mb-0">
                        <strong>Tanggal:</strong>
                        <?= htmlspecialchars($data['tanggal']) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>

    </div>

</div>

</body>
</html>
