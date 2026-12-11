
<?php
session_start();

require_once __DIR__ . '/../config/koneksi.php';

// Cek hak akses admin
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: ../pasien/login.php");
    exit;
}

// Menghitung jumlah data
function hitungData($conn, $tabel) {
    $tabel_diizinkan = ['pasien', 'dokter', 'antrian', 'layanan'];

    if (!in_array($tabel, $tabel_diizinkan, true)) {
        return 0;
    }

    $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$tabel`");

    if (!$query) {
        return 0;
    }

    $data = mysqli_fetch_assoc($query);
    return (int) $data['total'];
}

$total_pasien  = hitungData($conn, 'pasien');
$total_dokter  = hitungData($conn, 'dokter');
$total_antrian = hitungData($conn, 'antrian');
$total_layanan = hitungData($conn, 'layanan');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Klinik Online</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fa;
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
            padding: 0 20px;
        }

        h2 {
            margin-bottom: 8px;
        }

        .welcome {
            color: #64748b;
            margin-bottom: 25px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .card h3 {
            font-size: 15px;
            color: #64748b;
            margin-top: 0;
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            color: #087f8c;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
        }

        .menu a {
            display: block;
            background: white;
            padding: 22px;
            border-radius: 10px;
            text-decoration: none;
            color: #263445;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            border-left: 5px solid #087f8c;
        }

        .menu a:hover {
            background: #e8f7f8;
        }

        .menu h3 {
            margin: 0 0 8px;
            color: #087f8c;
        }

        .menu p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .logout {
            display: inline-block;
            margin-top: 25px;
            padding: 11px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<header>
    Sistem Antrian Online Klinik
</header>

<div class="container">

    <h2>Dashboard Admin</h2>

    <p class="welcome">
        Selamat datang, Administrator. Silakan kelola data klinik melalui menu berikut.
    </p>

    <h3>Ringkasan Data Klinik</h3>

    <div class="summary">

        <div class="card">
            <h3>Total Pasien</h3>
            <div class="number"><?php echo $total_pasien; ?></div>
        </div>

        <div class="card">
            <h3>Total Dokter</h3>
            <div class="number"><?php echo $total_dokter; ?></div>
        </div>

        <div class="card">
            <h3>Total Antrean</h3>
            <div class="number"><?php echo $total_antrian; ?></div>
        </div>

        <div class="card">
            <h3>Total Layanan</h3>
            <div class="number"><?php echo $total_layanan; ?></div>
        </div>

    </div>

    <h3>Menu Pengelolaan Klinik</h3>

    <div class="menu">

        <a href="data_pasien.php">
            <h3>Data Pasien</h3>
            <p>Melihat dan mengelola data pasien klinik.</p>
        </a>

        <a href="dokter.php">
            <h3>Data Dokter</h3>
            <p>Mengelola informasi dokter.</p>
        </a>

        <a href="antrian.php">
            <h3>Data Antrean</h3>
            <p>Mengelola nomor dan status antrean.</p>
        </a>

        <a href="layanan.php">
            <h3>Manajemen Layanan</h3>
            <p>Mengelola jenis layanan klinik.</p>
        </a>

        <a href="laporan.php">
            <h3>Laporan Klinik</h3>
            <p>Melihat laporan pendaftaran dan antrean.</p>
        </a>

        <a href="ubah_password.php">
            <h3>Ubah Password</h3>
            <p>Mengubah password administrator.</p>
        </a>

    </div>

    <a class="logout" href="../logout.php"
       onclick="return confirm('Apakah Anda yakin ingin keluar?')">
        Logout
    </a>

</div>

</body>
</html>
