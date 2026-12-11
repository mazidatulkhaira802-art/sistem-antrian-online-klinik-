
<?php
require_once __DIR__ . '/../config/koneksi.php';

$query = mysqli_query($conn,
    "SELECT dokter.nama_dokter, dokter.spesialis,
            jadwal.hari, jadwal.jam_mulai, jadwal.jam_selesai
     FROM jadwal
     INNER JOIN dokter ON jadwal.dokter_id = dokter.id
     ORDER BY FIELD(jadwal.hari,
       'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'),
       jadwal.jam_mulai"
);

if (!$query) {
    die("Gagal mengambil jadwal dokter.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Dokter - Klinik Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white text-center p-3">
            <h3>Jadwal Dokter Klinik</h3>
        </div>

        <div class="card-body">
            <p class="text-muted">
                Berikut adalah jadwal praktik dokter yang tersedia di klinik.
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Dokter</th>
                            <th>Spesialis</th>
                            <th>Hari</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php $no = 1; ?>

                    <?php while ($j = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($j['nama_dokter']) ?></td>
                            <td><?= htmlspecialchars($j['spesialis']) ?></td>
                            <td><?= htmlspecialchars($j['hari']) ?></td>
                            <td><?= htmlspecialchars(substr($j['jam_mulai'], 0, 5)) ?></td>
                            <td><?= htmlspecialchars(substr($j['jam_selesai'], 0, 5)) ?></td>
                        </tr>
                    <?php endwhile; ?>

                    <?php if (mysqli_num_rows($query) === 0): ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada jadwal dokter.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <a href="../index.php" class="btn btn-secondary">Kembali ke Beranda</a>
            <a href="daftar.php" class="btn btn-primary">Daftar Antrean</a>
        </div>
    </div>
</div>

</body>
</html>
