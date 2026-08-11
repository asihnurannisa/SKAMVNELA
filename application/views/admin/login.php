<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin — SKAM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        /* ===== GLOBAL STYLE ===== */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            height: 100vh;
            overflow: hidden;
            background: linear-gradient(135deg, #0d1b46, #1b3b7c, #0f224d);
            color: white;
            position: relative;
        }

        /* PATTERN HALUS */
        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url('https://www.transparenttextures.com/patterns/hexellence.png');
            opacity: 0.08;
        }

        /* SOFT GLOW KANAN-KIRI */
        .glow-left,
        .glow-right {
            position: absolute;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            filter: blur(130px);
            opacity: .55;
            z-index: -1;
        }
        .glow-left { background: #3579ff; top: -120px; left: -150px; }
        .glow-right { background: #1bb2ff; bottom: -160px; right: -130px; }

        /* ===== TEKS KIRI (MODERN CORPORATE) ===== */
        .left-box {
            padding-left: 100px;
            padding-right: 60px;
        }

        .title {
            font-size: 52px;
            font-weight: 700;
            color: #eaf1ff;
            letter-spacing: 1px;
            text-shadow: 0px 0px 12px rgba(0, 123, 255, .4);
        }

        .subtitle {
            font-size: 19px;
            max-width: 500px;
            opacity: .92;
            margin-top: 18px;
            line-height: 1.65;
        }

        /* GAMBAR PREMIUM */
        .hero-img {
            margin-top: 45px;
            width: 480px;
            animation: float 5s infinite ease-in-out;
            filter: drop-shadow(0px 0px 25px rgba(0,140,255,0.4));
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-18px); }
            100% { transform: translateY(0px); }
        }

        /* ===== LOGIN CARD NEW PREMIUM ===== */
        .login-card {
            width: 440px;
            padding: 50px;
            border-radius: 28px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.25);
            backdrop-filter: blur(22px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.4),
                        0 0 15px rgba(255, 255, 255, 0.22);
        }

        .login-title {
            font-size: 28px;
            font-weight: 700;
            color: #d7e6ff;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 0px 0px 10px rgba(0,160,255,0.5);
            letter-spacing: 1px;
        }

        /* INPUT */
        .form-label {
            color: #e5edff;
            font-size: 15px;
        }

        .form-control {
            height: 48px;
            border-radius: 14px;
            border: none;
            font-weight: 600;
            background: rgba(255,255,255,0.4);
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(0,140,255,0.6);
        }

        /* BUTTON PREMIUM */
        .btn-login {
            margin-top: 8px;
            height: 50px;
            border-radius: 16px;
            font-size: 17px;
            font-weight: 600;
            border: none;
            background: linear-gradient(135deg, #1d4fb8, #4f83ff);
            color: #fff;
            box-shadow: 0 6px 25px rgba(0,120,255,0.45);
            transition: 0.25s;
        }

        .btn-login:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 35px rgba(0,160,255,0.7);
        }

    </style>
</head>
<body>

<!-- Glow Decorative -->
<div class="glow-left"></div>
<div class="glow-right"></div>

<div class="container-fluid h-100">
    <div class="row h-100">

        <!-- BAGIAN TEKS KIRI -->
        <div class="col-md-7 d-flex flex-column justify-content-center left-box">
            <h1 class="title">Panel Admin SKAM</h1>

            <p class="subtitle">
               Akses pusat kendali Survei Kepuasan Pelayanan Surat Keterangan Atif Mahasiswa. Kelola data, pantau perkembangan,
                dan dapatkan analisis akurat dalam satu area admin terpusat.
            </p>

            <img src="<?= base_url('assets/admin.png') ?>" class="hero-img">


        </div>

        <!-- BAGIAN LOGIN -->
        <div class="col-md-5 d-flex justify-content-center align-items-center">

            <div class="login-card">

                <div class="login-title">LOGIN ADMIN</div>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('auth/login_action') ?>" method="post">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" required class="form-control" placeholder="Masukkan username">
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" required class="form-control" placeholder="Masukkan password">
                    </div>

                    <button class="btn btn-login w-100">Masuk Sekarang</button>
                </form>

            </div>

        </div>

    </div>
</div>

</body>
</html>
