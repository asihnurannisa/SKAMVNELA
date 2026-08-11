<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SKAM POLINELA - Survei</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- google font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root{
            --campus-blue-1: #1f4ea3;
            --campus-blue-2: #12346d;
            --bg: #f6f9fc;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: #222;
            overflow-x: hidden;
        }

        /* layout */
        .left-panel {
            position: relative;
            background: linear-gradient(180deg, rgba(11,32,82,0.95), rgba(28,39,104,0.98));
            padding: 50px 30px;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            border-radius: 0 40px 40px 0;
            box-shadow: 0 12px 40px rgba(17,25,63,0.32);
            overflow: hidden;
            /* glass blur + subtle white overlay */
            backdrop-filter: blur(6px);
        }

        /* glow border */
        .left-panel::before{
            content: "";
            position: absolute;
            inset: -2px;
            background: linear-gradient(90deg, rgba(31,78,163,0.15), rgba(18,52,109,0.15));
            z-index: 0;
            filter: blur(18px);
            border-radius: 0 42px 42px 0;
            pointer-events: none;
        }

        /* decorative animated ornaments */
        .ornament {
            position: absolute;
            z-index: 0;
            border-radius: 50%;
            opacity: .12;
            filter: blur(6px);
            animation: floaty 8s ease-in-out infinite;
        }
        .ornament.o1{
            width: 360px; height: 360px;
            right: -120px; top: -60px;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.08), rgba(255,255,255,0));
            transform: rotate(12deg);
            animation-duration: 10s;
        }
        .ornament.o2{
            width: 200px; height: 200px;
            right: -40px; bottom: -50px;
            background: linear-gradient(135deg, rgba(31,78,163,0.06), rgba(18,52,109,0.03));
            animation-duration: 12s;
        }
        @keyframes floaty {
            0% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-12px) scale(1.02); }
            100% { transform: translateY(0) scale(1); }
        }

        /* logo + titles */
        .logo-wrap {
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .logo-wrap img { width: 78px; height: auto; }
        .left-title {
            font-size: 48px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: -6px;
            z-index: 2;
        }
        .left-sub {
            font-size: 28px;
            font-weight: 600;
            opacity: .95;
            z-index: 2;
        }
        .motto {
            margin-top: 18px;
            font-size: 15px;
            color: rgba(255,255,255,0.92);
            z-index: 2;
            max-width: 340px;
        }

        .unit-box {
            background: rgba(255,255,255,0.07);
            color: #fff;
            padding: 12px 14px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            border-radius: 10px;
            margin-top: 20px;
            z-index: 2;
            backdrop-filter: blur(4px);
        }

        /* right panel */
        .right-panel {
            padding: 46px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            z-index: 2;
        }

        .form-card {
            width: 100%;
            background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(250,250,252,0.98));
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 12px 36px rgba(32,41,71,0.06);
            position: relative;
            overflow: hidden;
        }

        .question-title {
            font-size: 28px;
            font-weight: 700;
            color: #15233f;
        }
        .question-sub {
            font-size: 14px;
            color: #556;
            margin-bottom: 18px;
        }

        /* star styles */
        .star-box { margin-top: 18px; }
        .star {
            font-size: 62px;
            cursor: pointer;
            color: #d7d7d7;
            transition: transform .18s cubic-bezier(.2,.9,.3,1), color .18s;
            display: inline-block;
            margin: 0 6px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .star:hover {
            transform: scale(1.06);
            color: #ffd95a;
            filter: drop-shadow(0 8px 18px rgba(255,217,90,0.12));
        }
        .star.selected {
            color: #f2c200;
            transform: scale(1.12);
            animation: pop .22s ease;
        }
        @keyframes pop {
            0% { transform: scale(.8); }
            60% { transform: scale(1.18); }
            100% { transform: scale(1.12); }
        }

        .info-rating {
            margin-top: 14px;
            font-size: 16px;
            color: #333;
        }

        /* tombol biru kampus */
        .btn-next {
            margin-top: 34px;
            background: linear-gradient(135deg, var(--campus-blue-1), var(--campus-blue-2));
            color: white;
            font-size: 17px;
            padding: 12px 36px;
            border-radius: 40px;
            font-weight: 600;
            border: none;
            box-shadow: 0 10px 26px rgba(18,52,109,0.18);
            transition: transform .18s, box-shadow .18s;
        }
        .btn-next:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 40px rgba(18,52,109,0.22);
        }

        /* komentar card with icon */
        .komentar-card {
            margin-top: 18px;
            padding: 22px;
            border-radius: 14px;
            background: white;
            box-shadow: 0 10px 28px rgba(32,41,71,0.06);
            position: relative;
        }
        .komentar-card .textarea-wrap {
            position: relative;
        }
        .komentar-card textarea {
            width: 100%;
            border-radius: 10px;
            border: 1px solid #e4e7ee;
            padding: 16px 48px 16px 16px;
            height: 140px;
            resize: vertical;
            font-size: 15px;
            color: #222;
        }
        .komentar-card .ta-icon {
            position: absolute;
            right: 14px;
            top: 14px;
            font-size: 22px;
            color: var(--campus-blue-2);
            opacity: .9;
        }
        .komentar-note {
            font-size: 13px;
            color: #556;
            margin-top: 10px;
        }

        /* small screens */
        @media (max-width: 991px) {
            .left-panel { min-height: auto; height: auto; border-radius: 0 0 0 0; padding: 28px; }
            .left-panel::before { display: none; }
            .ornament { display: none; }
            .right-panel { padding: 28px; }
            .logo-wrap img { width: 62px; }
            .left-title { font-size: 36px; }
            .left-sub { font-size: 22px; }
            .star { font-size: 48px; }
        }
    </style>
</head>

<body>
<div class="container-fluid g-0">
    <div class="row g-0">

        <!-- LEFT PANEL -->
        <div class="col-lg-4 left-panel">
            <!-- ornaments -->
            <div class="ornament o1"></div>
            <div class="ornament o2"></div>

            <div class="logo-wrap" id="logoWrap">
                <img src="<?php echo base_url('assets/logo.png'); ?>" alt="logo">
                <div>
                    <div class="left-title">SKAMV</div>
                    <div class="left-sub">POLINELA</div>
                </div>
            </div>

            <p class="motto">Privasi Anda aman. Berikan penilaian jujur berdasarkan pengalaman agar layanan SKAM kami makin cepat dan responsif.</p>

            <hr style="border-color: rgba(255,255,255,0.12); width: 80%;">

            <p class="fw-bold" style="z-index:2;">UNIT PENYELENGGARA :</p>
            <div class="unit-box">AKADEMIK POLITEKNIK NEGERI LAMPUNG</div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="col-lg-8 right-panel">
            <div class="form-card">

                <form id="surveyForm" action="<?= site_url('survei/submit') ?>" method="POST">
                    <?php
                        $total = count($aspek);
                        $i = 0;
                        foreach ($aspek as $a):
                    ?>

                    <!-- HALAMAN PERTANYAAN -->
                    <div class="question-page" id="q<?= $i ?>" style="<?= $i == 0 ? '' : 'display:none;' ?>">
                        <div class="question-title"><?= $a->nama_aspek ?></div>
                        <div class="question-sub">Pilih bintang di bawah ini berdasarkan pengalaman Anda.</div>

                        <div class="star-box text-center">
                            <?php for ($b = 1; $b <= 5; $b++): ?>
                                <span class="star" onclick="pilihStar(<?= $i ?>, <?= $b ?>)" id="s<?= $i ?>_<?= $b ?>">&#9733;</span>
                            <?php endfor; ?>
                        </div>

                        <input type="hidden" name="rating[<?= $a->id_aspek ?>]" id="rating<?= $i ?>">
                        <div class="info-rating text-center" id="ratingText<?= $i ?>">Belum Dinilai</div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn-next" onclick="nextQ(<?= $i ?>)">Lanjut →</button>
                        </div>
                    </div>

                    <?php $i++; endforeach; ?>

                    <!-- HALAMAN KOMENTAR -->
                    <div id="halKomentar" style="display:none;">
                        <div class="question-title">Berikan Saran / Kritik</div>

                        <div class="komentar-card">
                            <div class="textarea-wrap">
                                <textarea name="komentar" placeholder="Tuliskan saran atau masukan singkat..."></textarea>
                                <i class="bi bi-chat-left-text-fill ta-icon"></i>
                            </div>
                            <div class="komentar-note">Opsional — tuliskan hal yang menurut Anda perlu diperbaiki atau diapresiasi.</div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn-next">Kirim Survei</button>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
    // init
    let total = <?= $total ?>;

    // animate logo wrap (fade-up) once on load
    $(document).ready(function(){
        $("#logoWrap")
            .css({opacity: 0, transform: 'translateY(10px)'})
            .animate({opacity: 1}, {duration: 600});
    });

    // pilih star
    function pilihStar(q, star) {
        for (let i = 1; i <= 5; i++) {
            $("#s" + q + "_" + i).removeClass("selected");
        }
        for (let i = 1; i <= star; i++) {
            $("#s" + q + "_" + i).addClass("selected");
        }

        $("#rating" + q).val(star);
        $("#ratingText" + q).html("Anda memberi nilai: " + star + " ⭐");
        $("#ratingText" + q).css({opacity: 0.6}).animate({opacity: 1}, 250);
    }

    // next question
    function nextQ(i) {
        if ($("#rating" + i).val() === "") {
            Swal.fire({
                icon: "warning",
                title: "Belum memilih rating!",
                text: "Pilih bintang dulu ya.",
                confirmButtonColor: "#1f4ea3"
            });
            return;
        }

        $("#q" + i).fadeOut(220, function () {
            if (i + 1 < total) {
                $("#q" + (i + 1)).fadeIn(300);
            } else {
                $("#halKomentar").fadeIn(300);
                $('html, body').animate({scrollTop: $("#halKomentar").offset().top - 80}, 400);
            }
        });
    }


    // ===============================
    //       SUBMIT SURVEI PREMIUM
    // ===============================
    $("#surveyForm").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "<?= site_url('survei/submit'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",

            success: function (res) {

                if (res.status === true) {

                    Swal.fire({
                        icon: "success",
                        title: "Terima kasih!",
                        text: "Survei Anda berhasil dikirim.",
                        confirmButtonText: "Kembali ke Dashboard",
                        confirmButtonColor: "#1f4ea3",
                        backdrop: `rgba(0,0,0,0.5)`
                    }).then(() => {
                        
                        // efek fade out premium
                        $("body").fadeOut(350, function(){
                            window.location.href = "<?= site_url('dashboard'); ?>";
                        });

                    });

                } else {
                    Swal.fire({
                        icon: "warning",
                        title: "Gagal",
                        text: res.message,
                        confirmButtonColor: "#1f4ea3"
                    });
                }
            },

            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Terjadi kesalahan pada server.",
                    confirmButtonColor: "#1f4ea3"
                });
            }
        });
    });
</script>


</body>
</html>
