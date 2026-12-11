
<?php
require_once __DIR__ . '/../config/koneksi.php';

$pesan = "";
$nomor = "";
$berhasil = false;

$pilihan_dokter = [];
$pilihan_layanan = [];

$hasil_dokter = mysqli_query(
    $conn,
    "SELECT id, nama_dokter, spesialis FROM dokter ORDER BY nama_dokter"
);

$hasil_layanan = mysqli_query(
    $conn,
    "SELECT id, nama_layanan FROM layanan ORDER BY nama_layanan"
);

if (!$hasil_dokter || !$hasil_layanan) {
    die("Data dokter atau layanan gagal ditampilkan.");
}

while ($d = mysqli_fetch_assoc($hasil_dokter)) {
    $pilihan_dokter[] = $d;
}

while ($l = mysqli_fetch_assoc($hasil_layanan)) {
    $pilihan_layanan[] = $l;
}

// Fungsi untuk menentukan layanan berdasarkan spesialisasi
function layananSesuai($spesialis, $nama_layanan) {
    $spesialis = strtolower(trim($spesialis));
    $layanan = strtolower(trim($nama_layanan));

    if ($layanan === "konsultasi kesehatan") {
        return true;
    }

    if (strpos($spesialis, "umum") !== false) {
        return $layanan === "pemeriksaan umum";
    }

    if (strpos($spesialis, "anak") !== false) {
        return $layanan === "pemeriksaan anak";
    }

    if (strpos($spesialis, "mata") !== false) {
        return $layanan === "pemeriksaan mata";
    }

    if (strpos($spesialis, "gigi") !== false) {
        return $layanan === "pemeriksaan gigi";
    }

    return false;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['daftar'])) {

    $nama = trim($_POST['nama'] ?? '');
    $nik = trim($_POST['nik'] ?? '');
    $hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $dokter_id = (int)($_POST['dokter_id'] ?? 0);
    $layanan_id = (int)($_POST['layanan_id'] ?? 0);

    if (
        $nama === '' || $nik === '' || $hp === '' ||
        $alamat === '' || $dokter_id <= 0 || $layanan_id <= 0
    ) {
        $pesan = "Semua data wajib diisi.";

    } elseif (!preg_match('/^[0-9]{16}$/', $nik)) {
        $pesan = "NIK harus terdiri dari 16 angka.";

    } elseif (!preg_match('/^[0-9+\-\s]{10,20}$/', $hp)) {
        $pesan = "Format nomor HP tidak valid.";

    } elseif (strlen($nama) > 100 || strlen($alamat) > 500) {
        $pesan = "Nama atau alamat terlalu panjang.";

    } else {

        $tanggal = date('Y-m-d');

        try {
            mysqli_begin_transaction($conn);

            // Ambil dan kunci data dokter
            $stmt = mysqli_prepare(
                $conn,
                "SELECT id, spesialis FROM dokter WHERE id = ? FOR UPDATE"
            );

            mysqli_stmt_bind_param($stmt, "i", $dokter_id);
            mysqli_stmt_execute($stmt);

            $data_dokter = mysqli_fetch_assoc(
                mysqli_stmt_get_result($stmt)
            );

            mysqli_stmt_close($stmt);

            if (!$data_dokter) {
                throw new Exception("Dokter tidak ditemukan.");
            }

            // Ambil data layanan
            $stmt = mysqli_prepare(
                $conn,
                "SELECT id, nama_layanan FROM layanan WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $layanan_id);
            mysqli_stmt_execute($stmt);

            $data_layanan = mysqli_fetch_assoc(
                mysqli_stmt_get_result($stmt)
            );

            mysqli_stmt_close($stmt);

            if (!$data_layanan) {
                throw new Exception("Layanan tidak ditemukan.");
            }

            // Pastikan layanan sesuai dengan dokter
            if (!layananSesuai(
                $data_dokter['spesialis'],
                $data_layanan['nama_layanan']
            )) {
                throw new Exception(
                    "Layanan tidak sesuai dengan spesialisasi dokter."
                );
            }

            // Simpan data pasien
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO pasien (nama, nik, no_hp, alamat)
                 VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $nama,
                $nik,
                $hp,
                $alamat
            );

            mysqli_stmt_execute($stmt);

            $pasien_id = mysqli_insert_id($conn);

            mysqli_stmt_close($stmt);

            // Ambil nomor antrean terakhir hari ini
            $stmt = mysqli_prepare(
                $conn,
                "SELECT MAX(nomor_antrian) AS terakhir
                 FROM antrian
                 WHERE tanggal = ?"
            );

            mysqli_stmt_bind_param($stmt, "s", $tanggal);
            mysqli_stmt_execute($stmt);

            $data = mysqli_fetch_assoc(
                mysqli_stmt_get_result($stmt)
            );

            mysqli_stmt_close($stmt);

            $nomor = ((int)($data['terakhir'] ?? 0)) + 1;

            // Simpan data antrean
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO antrian
                (pasien_id, dokter_id, layanan_id, tanggal, nomor_antrian)
                VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "iiisi",
                $pasien_id,
                $dokter_id,
                $layanan_id,
                $tanggal,
                $nomor
            );

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            mysqli_commit($conn);

            $berhasil = true;

            $pesan = "Pendaftaran berhasil! Nomor antrean kamu: A"
                . str_pad($nomor, 3, "0", STR_PAD_LEFT);

        } catch (Throwable $e) {

            mysqli_rollback($conn);

            error_log("Pendaftaran gagal: " . $e->getMessage());

            $pesan = $e->getMessage() ===
                "Layanan tidak sesuai dengan spesialisasi dokter."
                ? $e->getMessage()
                : "Pendaftaran gagal. Silakan coba kembali.";
        }
    }
}

// Data dokter dan layanan untuk JavaScript
$layanan_js = [];

foreach ($pilihan_layanan as $l) {
    $layanan_js[] = [
        "id" => (int)$l['id'],
        "nama" => $l['nama_layanan']
    ];
}

$dokter_js = [];

foreach ($pilihan_dokter as $d) {
    $layanan_cocok = [];

    foreach ($pilihan_layanan as $l) {
        if (layananSesuai($d['spesialis'], $l['nama_layanan'])) {
            $layanan_cocok[] = [
                "id" => (int)$l['id'],
                "nama" => $l['nama_layanan']
            ];
        }
    }

    $dokter_js[] = [
        "id" => (int)$d['id'],
        "nama" => $d['nama_dokter'],
        "layanan" => $layanan_cocok
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pendaftaran Antrian Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto border-0" style="max-width:650px">

        <div class="card-header bg-primary text-white text-center p-3">
            <h3 class="mb-0">Pendaftaran Antrian Klinik</h3>
        </div>

        <div class="card-body p-4">

            <?php if ($pesan !== ""): ?>
                <div class="alert alert-<?= $berhasil ? 'success' : 'danger' ?>">
                    <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (!$berhasil): ?>

                <div class="alert alert-info">
                    Data yang Anda masukkan digunakan untuk keperluan
                    pendaftaran dan pengelolaan antrean klinik.
                    Data pribadi pasien tidak boleh dibagikan kepada
                    pihak yang tidak berwenang.
                </div>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama"
                               class="form-control" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" name="nik"
                               class="form-control"
                               inputmode="numeric"
                               maxlength="16"
                               pattern="[0-9]{16}" required>
                        <small class="text-muted">
                            NIK harus terdiri dari 16 angka.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor HP</label>
                        <input type="tel" name="no_hp"
                               class="form-control"
                               maxlength="20" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  maxlength="500" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Dokter</label>

                        <select name="dokter_id" id="dokter_id"
                                class="form-select" required>

                            <option value="">-- Pilih Dokter --</option>

                            <?php foreach ($pilihan_dokter as $d): ?>
                                <option value="<?= (int)$d['id'] ?>">
                                    <?= htmlspecialchars($d['nama_dokter']) ?>
                                    (<?= htmlspecialchars($d['spesialis']) ?>)
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Layanan</label>

                        <select name="layanan_id" id="layanan_id"
                                class="form-select" required disabled>

                            <option value="">
                                -- Pilih Dokter Terlebih Dahulu --
                            </option>

                        </select>

                        <small class="text-muted">
                            Pilihan layanan akan menyesuaikan dokter yang dipilih.
                        </small>
                    </div>

                    <button type="submit" name="daftar"
                            class="btn btn-primary w-100">
                        Ambil Nomor Antrean
                    </button>

                    <a href="../index.php"
                       class="btn btn-outline-secondary w-100 mt-2">
                        Kembali ke Beranda
                    </a>

                </form>

            <?php else: ?>

                <a href="../cek_antrian.php"
                   class="btn btn-primary w-100">
                    Cek Status Antrean
                </a>

                <a href="../index.php"
                   class="btn btn-outline-secondary w-100 mt-2">
                    Kembali ke Beranda
                </a>

            <?php endif; ?>

        </div>
    </div>
</div>

<script>
const daftarDokter = <?= json_encode(
    $dokter_js,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const pilihDokter = document.getElementById("dokter_id");
const pilihLayanan = document.getElementById("layanan_id");

if (pilihDokter && pilihLayanan) {

    pilihDokter.addEventListener("change", function () {

        const idDokter = this.value;

        pilihLayanan.innerHTML = "";

        if (idDokter === "") {
            pilihLayanan.disabled = true;

            pilihLayanan.innerHTML =
                '<option value="">-- Pilih Dokter Terlebih Dahulu --</option>';

            return;
        }

        const dokter = daftarDokter.find(
            item => item.id == idDokter
        );

        if (!dokter || dokter.layanan.length === 0) {
            pilihLayanan.disabled = true;

            pilihLayanan.innerHTML =
                '<option value="">Layanan belum tersedia</option>';

            return;
        }

        pilihLayanan.disabled = false;

        pilihLayanan.innerHTML =
            '<option value="">-- Pilih Layanan --</option>';

        dokter.layanan.forEach(function (layanan) {

            const option = document.createElement("option");

            option.value = layanan.id;
            option.textContent = layanan.nama;

            pilihLayanan.appendChild(option);
        });
    });
}
</script>

</body>
</html>
