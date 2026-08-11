<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Survei SKAM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- google font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #eaf1ff, #f5f7fa);
            overflow-x: hidden;
            position: relative;
        }

        /* FLOATING ORNAMENT */
        .circle1, .circle2 {
            position: fixed;
            border-radius: 50%;
            filter: blur(45px);
            opacity: 0.45;
            z-index: -1;
            animation: floating 10s infinite ease-in-out alternate;
        }
        .circle1 {
            width: 260px; height: 260px;
            background: #c7d8ff;
            top: -60px; left: -60px;
        }
        .circle2 {
            width: 300px; height: 300px;
            background: #d9e8ff;
            bottom: -80px; right: -50px;
        }
        @keyframes floating {
            0% { transform: translateY(0px); }
            100% { transform: translateY(35px); }
        }

        /* ANIMASI */
        .fade-up {
            opacity: 0;
            transform: translateY(40px);
            transition: all .9s ease;
        }
        .fade-up.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.7) !important;
            backdrop-filter: blur(20px);
            padding: 15px 0;
            box-shadow: 0 6px 26px rgba(0,0,0,.08);
        }
        .navbar a {
            font-weight: 500;
            margin-left: 32px;
            color: #1f4ea3 !important;
            transition: .3s;
        }
        .navbar a:hover {
            color: #0a1f4f !important;
            transform: translateY(-3px);
        }

        /* HERO */
        .hero {
            padding-top: 150px;
            padding-bottom: 90px;
        }
        .hero-title {
            font-size: 52px;
            font-weight: 700;
            line-height: 1.25;
        }
        .highlight-text {
            background: linear-gradient(135deg, #1f4ea3, #113b85);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero .btn {
            padding: 15px 42px;
            font-size: 18px;
            border-radius: 40px;
            box-shadow: 0 10px 25px rgba(31,78,163,.25);
            transition: .3s;
        }
        .hero .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 35px rgba(31,78,163,.35);
        }
        .hero-img {
            filter: drop-shadow(0 15px 35px rgba(0,0,0,.18));
            transition: .4s;
            border-radius: 20px;
        }
        .hero-img:hover {
            transform: scale(1.05);
        }

        /* CARD FITUR */
        .fitur-card {
            border-radius: 20px;
            padding: 35px 25px;
            background: rgba(255,255,255,0.65);
            backdrop-filter: blur(14px);
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
            transition: .4s;
            height: 100%;
        }
        .fitur-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 18px 50px rgba(0,0,0,.15);
        }
        .fitur-icon {
            font-size: 48px;
            color: #1f4ea3;
            text-shadow: 0 4px 12px rgba(31,78,163,.25);
        }

        /* ALUR */
        .alur-step {
            background: rgba(255,255,255,.7);
            backdrop-filter: blur(15px);
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            padding: 25px;
            border-radius: 16px;
            transition: .3s;
        }
        .alur-step:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(0,0,0,.12);
        }

        /* FOOTER */
        footer {
            background: #1f4ea3;
            color: white;
            padding: 9px 0;
        }
    </style>
</head>

<body>

<!-- ORNAMENT -->
<div class="circle1"></div>
<div class="circle2"></div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">

        <a class="navbar-brand fw-bold fs-4 text-dark">
            <i class="bi bi-mortarboard-fill text-primary"></i>
            SKAM<span class="highlight-text">VNELA</span>
        </a>

        <div class="ms-auto">
            <a href="<?= site_url('dashboard') ?>"> <i class="bi bi-house-door"></i> Dashboard</a>
            <a href="<?= site_url('survei') ?>"> <i class="bi bi-journal-check"></i> Isi Survei</a>
            <a href="#kontak"> <i class="bi bi-telephone"></i> Kontak</a>
        </div>

    </div>
</nav>


<!-- HERO -->
<div class="container hero fade-up">
    <div class="row align-items-center">

        <div class="col-md-6">
            <p class="text-primary fw-semibold">POLITEKNIK NEGERI LAMPUNG</p>

            <h1 class="hero-title">
                Survei Kepuasan  
                <span class="highlight-text"><br>Pelayanan SKAM</span>
            </h1>

            <p class="mt-3 text-secondary">
                Kami berkomitmen untuk terus meningkatkan mutu pelayanan Surat
                Keterangan Aktif Mahasiswa melalui survei yang Anda isi.
            </p>

            <a href="<?= site_url('survei') ?>" class="btn btn-primary mt-4">
                Mulai Isi Survei
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>

        <div class="col-md-6 text-center">
            <img src="<?= base_url('assets/survei.jpg') ?>"
                 class="img-fluid hero-img"
                 style="max-width: 90%;">
        </div>

    </div>
</div>


<!-- ABOUT -->
<div class="container fade-up mt-5">
    <h2 class="section-title text-center mb-4">Tentang Layanan SKAM</h2>

    <p class="text-center w-75 mx-auto text-secondary">
        Layanan Surat Keterangan Aktif Mahasiswa (SKAM) merupakan bagian penting dari administrasi kampus.
        Survei ini bertujuan untuk mengevaluasi pengalaman mahasiswa dalam pengajuan SKAM sehingga pelayanan
        dapat terus diperbaiki dan lebih cepat, transparan, dan responsif.
    </p>
</div>


<!-- FITUR -->
<div class="container mt-5 fade-up">
    <h2 class="section-title text-center mb-5">Fitur Pelayanan</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="fitur-card text-center">
                <i class="bi bi-lightning-charge fitur-icon"></i>
                <h5 class="mt-3 fw-bold">Proses Cepat</h5>
                <p class="text-secondary">
                    Pengajuan dan pemrosesan SKAM dilakukan dengan sistem yang ringkas dan efisien.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="fitur-card text-center">
                <i class="bi bi-shield-check fitur-icon"></i>
                <h5 class="mt-3 fw-bold">Data Aman</h5>
                <p class="text-secondary">
                    Seluruh data mahasiswa dijaga kerahasiaannya sesuai standar keamanan kampus.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="fitur-card text-center">
                <i class="bi bi-people fitur-icon"></i>
                <h5 class="mt-3 fw-bold">Pelayanan Ramah</h5>
                <p class="text-secondary">
                    Layanan diberikan dengan profesional oleh staf akademik yang kompeten.
                </p>
            </div>
        </div>

    </div>
</div>


<!-- ALUR -->
<div class="container fade-up mt-5">
    <h2 class="section-title text-center mb-5">Alur Pengajuan SKAM</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="alur-step">
                <h5><i class="bi bi-pencil-square text-primary"></i> 1. Isi Form</h5>
                <p class="text-secondary">
                    Mahasiswa mengisi form pengajuan SKAM secara lengkap.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="alur-step">
                <h5><i class="bi bi-hourglass-split text-primary"></i> 2. Proses Verifikasi</h5>
                <p class="text-secondary">
                    Data diverifikasi oleh bagian akademik sesuai ketentuan.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="alur-step">
                <h5><i class="bi bi-file-earmark-check text-primary"></i> 3. SKAM Diterbitkan</h5>
                <p class="text-secondary">
                    Mahasiswa dapat mengambil SKAM atau mengunduh versi digital jika tersedia.
                </p>
            </div>
        </div>

    </div>
</div>


<!-- KONTAK -->
<div class="container fade-up mt-5" id="kontak">
    <h2 class="section-title text-center mb-4">Kontak Layanan</h2>

    <p class="text-center text-secondary">
        Butuh bantuan? Hubungi layanan akademik Politeknik Negeri Lampung:
    </p>

    <div class="text-center mt-3">
        <p><i class="bi bi-telephone-fill text-primary"></i> (0721) 703-995</p>
        <p><i class="bi bi-envelope-fill text-primary"></i> akademik@polinela.ac.id</p>
        <p><i class="bi bi-geo-alt-fill text-primary"></i>  Jl. Soekarno Hatta No.10, Rajabasa Raya, <br>Kec. Rajabasa, Kota Bandar Lampung, Lampung 35144</p>
    </div>
</div>

<!-- FOOTER -->
<footer class="mt-5">
    <div class="container text-center">
        <p class="mb-1">© <?= date('Y') ?> Politeknik Negeri Lampung</p>
        <p>Survei Kepuasan Pelayanan Surat Keterangan Aktif Mahasiswa</p>
    </div>
</footer>

<script>
    // Animasi Scroll
    document.addEventListener("scroll", () => {
        document.querySelectorAll(".fade-up").forEach(el => {
            if (el.getBoundingClientRect().top < window.innerHeight - 70) {
                el.classList.add("show");
            }
        });
    });
</script>

</body>
</html>
