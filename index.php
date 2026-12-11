
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sistem Antrian Online Klinik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
        }

        .navbar {
            background: #172554;
        }

        .hero {
            background: linear-gradient(135deg, #172554, #2563eb);
            color: white;
            padding: 90px 20px;
            border-radius: 0 0 35px 35px;
        }

        .hero h1 {
            font-weight: bold;
        }

        .menu-card {
            background: white;
            border: none;
            border-radius: 18px;
            padding: 30px 20px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
            transition: .3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
        }

        .menu-icon {
            font-size: 45px;
            color: #2563eb;
            margin-bottom: 15px;
        }

        .section-title {
            color: #172554;
            font-weight: bold;
        }

        footer {
            background: #172554;
            color: white;
            padding: 20px;
            margin-top: 70px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            <i class="bi bi-hospital"></i>
            Klinik Online
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menuNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuNavbar">
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="index.php">Beranda</a>
                <a class="nav-link" href="pasien/daftar.php">Pendaftaran</a>
                <a class="nav-link" href="pasien/jadwal.php">Jadwal Dokter</a>
                <a class="nav-link" href="cek_antrian.php">Cek Antrian</a>
                <a class="nav-link" href="pasien/login.php">Login Admin</a>
            </div>
        </div>

    </div>
</nav>

<!-- HERO -->
<section class="hero text-center">
    <div class="container">

        <i class="bi bi-hospital" style="font-size: 65px;"></i>

        <h1 class="mt-3">
            Selamat Datang di Klinik Online
        </h1>

        <p class="lead mt-3">
            Sistem Antrian Online Klinik yang memudahkan
            pasien melakukan pendaftaran dan mengecek status antrian.
        </p>

        <div class="mt-4">

            <a href="pasien/daftar.php" class="btn btn-light btn-lg me-2 mb-2">
                <i class="bi bi-calendar-check"></i>
                Daftar Antrian
            </a>

            <a href="cek_antrian.php" class="btn btn-outline-light btn-lg mb-2">
                <i class="bi bi-search"></i>
                Cek Status Antrian
            </a>

        </div>
    </div>
</section>

<!-- MENU UTAMA -->
<section class="container py-5">

    <div class="text-center mb-5">
        <h2 class="section-title">
            Layanan Klinik
        </h2>

        <p class="text-secondary">
            Silakan pilih layanan yang ingin Anda gunakan.
        </p>
    </div>

    <div class="row g-4">

        <!-- PENDAFTARAN -->
        <div class="col-md-6 col-lg-3">
            <div class="menu-card text-center">

                <div class="menu-icon">
                    <i class="bi bi-calendar-plus"></i>
                </div>

                <h4 class="fw-bold">Pendaftaran Pasien</h4>

                <p class="text-secondary">
                    Daftarkan diri Anda untuk mendapatkan nomor antrian klinik.
                </p>

                <a href="pasien/daftar.php" class="btn btn-primary w-100">
                    Daftar Sekarang
                </a>

            </div>
        </div>

        <!-- JADWAL DOKTER -->
        <div class="col-md-6 col-lg-3">
            <div class="menu-card text-center">

                <div class="menu-icon">
                    <i class="bi bi-calendar-week"></i>
                </div>

                <h4 class="fw-bold">Jadwal Dokter</h4>

                <p class="text-secondary">
                    Lihat nama dokter, spesialis, hari, dan jam praktik dokter.
                </p>

                <a href="pasien/jadwal.php" class="btn btn-primary w-100">
                    Lihat Jadwal
                </a>

            </div>
        </div>

        <!-- CEK ANTRIAN -->
        <div class="col-md-6 col-lg-3">
            <div class="menu-card text-center">

                <div class="menu-icon">
                    <i class="bi bi-card-checklist"></i>
                </div>

                <h4 class="fw-bold">Cek Status Antrian</h4>

                <p class="text-secondary">
                    Periksa nomor antrian dan status pendaftaran Anda secara online.
                </p>

                <a href="cek_antrian.php" class="btn btn-primary w-100">
                    Cek Sekarang
                </a>

            </div>
        </div>

        <!-- ADMIN -->
        <div class="col-md-6 col-lg-3">
            <div class="menu-card text-center">

                <div class="menu-icon">
                    <i class="bi bi-person-lock"></i>
                </div>

                <h4 class="fw-bold">Admin Klinik</h4>

                <p class="text-secondary">
                    Admin dapat mengelola data pasien, dokter, jadwal, dan antrian klinik.
                </p>

                <a href="pasien/login.php" class="btn btn-primary w-100">
                    Login Admin
                </a>

            </div>
        </div>

    </div>
</section>

<!-- INFORMASI -->
<section class="container text-center pb-5">

    <h3 class="section-title mb-3">
        Mengapa Menggunakan Klinik Online?
    </h3>

    <p class="text-secondary">
        Pendaftaran lebih mudah, jadwal praktik dokter dapat dilihat secara online,
        nomor antrian dapat diperiksa, dan pasien tidak perlu datang terlebih dahulu
        hanya untuk mengetahui informasi layanan klinik.
    </p>

</section>

<!-- FOOTER -->
<footer class="text-center">

    <div class="container">

        <h5 class="fw-bold">
            <i class="bi bi-hospital"></i>
            Sistem Antrian Online Klinik
        </h5>

        <p class="mb-0">
            © 2026 Klinik Online. Semua Hak Dilindungi.
        </p>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
