
<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/../config/koneksi.php';

$pesan = "";

// Tambah jadwal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $dokter_id = (int)($_POST['dokter_id'] ?? 0);
    $hari = trim($_POST['hari'] ?? '');
    $jam_mulai = $_POST['jam_mulai'] ?? '';
    $jam_selesai = $_POST['jam_selesai'] ?? '';

    $daftar_hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    if (
        $dokter_id <= 0 ||
        !in_array($hari, $daftar_hari, true) ||
        !preg_match('/^\d{2}:\d{2}$/', $jam_mulai) ||
        !preg_match('/^\d{2}:\d{2}$/', $jam_selesai) ||
        $jam_mulai >= $jam_selesai
    ) {
        $pesan = "Data jadwal tidak valid.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO jadwal (dokter_id, hari, jam_mulai, jam_selesai)
             SELECT id, ?, ?, ? FROM dokter WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt, "sssi", $hari, $jam_mulai, $jam_selesai, $dokter_id
        );

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            $pesan = "Jadwal dokter berhasil ditambahkan.";
        } else {
            $pesan = "Jadwal gagal ditambahkan. Periksa kembali data dokter.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Hapus jadwal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $id = (int)($_POST['id'] ?? 0);

    $stmt = mysqli_prepare($conn, "DELETE FROM jadwal WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
        $pesan = "Jadwal berhasil dihapus.";
    } else {
        $pesan = "Jadwal gagal dihapus.";
    }

    mysqli_stmt_close($stmt);
}

// Ambil daftar dokter
$dokter = mysqli_query($conn,
    "SELECT id, nama_dokter FROM dokter ORDER BY nama_dokter"
);

// Ambil jadwal dokter
$jadwal = mysqli_query($conn,
    "SELECT jadwal.id, dokter.nama_dokter, jadwal.hari,
            jadwal.jam_mulai, jadwal.jam_selesai
     FROM jadwal
     JOIN dokter ON jadwal.dokter_id = dokter.id
     ORDER BY FIELD(jadwal.hari,
       'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'),
       jadwal.jam_mulai"
);

if (!$dokter || !$jadwal) {
    die("Gagal mengambil data: " . htmlspecialchars(mysqli_error($conn)));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Manajemen Jadwal Dokter</h3>
        </div>

        <div class="card-body">
            <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali ke Dashboard</a>

            <?php if ($pesan): ?>
                <div class="alert alert-info">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <h5>Tambah Jadwal Dokter</h5>

            <form method="POST" class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Pilih Dokter</label>
                    <select name="dokter_id" class="form-select" required>
                        <option value="">-- Pilih Dokter --</option>
                        <?php while ($d = mysqli_fetch_assoc($dokter)): ?>
                            <option value="<?= (int)$d['id'] ?>">
                                <?= htmlspecialchars($d['nama_dokter']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Hari</label>
                    <select name="hari" class="form-select" required>
                        <option value="">-- Pilih Hari --</option>
                        <?php foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h): ?>
                            <option value="<?= $h ?>"><?= $h ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" required>
                </div>

                <div class="col-12">
                    <button type="submit" name="tambah" class="btn btn-primary">
                        Simpan Jadwal
                    </button>
                </div>
            </form>

            <hr>

            <h5>Daftar Jadwal Dokter</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Dokter</th>
                            <th>Hari</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no = 1; ?>
                    <?php while ($j = mysqli_fetch_assoc($jadwal)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($j['nama_dokter']) ?></td>
                            <td><?= htmlspecialchars($j['hari']) ?></td>
                            <td><?= htmlspecialchars(substr($j['jam_mulai'], 0, 5)) ?></td>
                            <td><?= htmlspecialchars(substr($j['jam_selesai'], 0, 5)) ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                    <input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
                                    <button type="submit" name="hapus" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                    <?php if (mysqli_num_rows($jadwal) === 0): ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada jadwal dokter.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
