<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Grafik Survei — Premium</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

     <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">


    <style>
        :root{
            --blue1:#1f4ea3;
            --blue2:#12346d;
            --muted:#6b7280;
            --card:#ffffff;
            --glass: rgba(255,255,255,0.92);
        }
        *{box-sizing:border-box}
        body{
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #f6f9ff 0%, #eef3ff 100%);
            color:#122;
            margin:0;
        }

        /* ====== SIDEBAR (SAME AS REKAP) ====== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 260px;
            padding: 28px;
            background: linear-gradient(180deg, rgba(31,78,163,0.06), rgba(18,52,109,0.02));
            border-right: 1px solid rgba(31,78,163,0.06);
            display: flex;
            flex-direction: column;
            gap: 18px;
            z-index: 1000;
        }
        .brand { display:flex; align-items:center; gap:12px; }
        .brand .logo { width:54px; height:54px; border-radius:10px; overflow:hidden; box-shadow: 0 8px 20px rgba(18,52,109,0.12); background:#fff; display:flex; align-items:center; justify-content:center; }
        .brand .title { font-size:18px; font-weight:700; color:var(--blue2); }
        .brand .sub { font-size:12px; color:var(--muted); margin-top:-4px; }

        .nav-menu { margin-top:6px; display:flex; flex-direction:column; gap:6px; }
        .menu-item {
            display:flex; align-items:center; gap:12px;
            padding:12px 14px; border-radius:12px; color:var(--blue2);
            font-weight:600; text-decoration:none;
            transition: all .18s ease;
        }
        .menu-item i { width:20px; font-size:16px; color:var(--blue1); }
        .menu-item:hover { transform: translateX(6px); background: rgba(31,78,163,0.06); color:var(--blue1); }

        .menu-item.active {
            background: linear-gradient(90deg, rgba(31,78,163,0.95), rgba(18,52,109,0.95));
            color: white; box-shadow: 0 12px 34px rgba(18,52,109,0.16);
        }

        .sidebar .nav-bottom { margin-top:auto; }

        /* Content wrapper to avoid overlaying by sidebar */
        .content-wrapper {
            margin-left: 280px; /* room for sidebar */
            padding: 28px;
        }

        /* preserve existing Grafik styles below */

        .container-xl {
            max-width:1200px;
        }

        .title-box {
            background: var(--card);
            padding:20px 22px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(18,52,109,0.06);
            border-left: 6px solid var(--blue1);
        }
        .title-box h3 { color:var(--blue2); margin:0; font-weight:700; }
        .title-box p { margin:6px 0 0 0; color:var(--muted); }

        .top-row { margin-top:18px; display:flex; gap:18px; flex-wrap:wrap; }
        .mini-card {
            flex:1 1 32%;
            background:var(--card);
            border-radius:12px;
            padding:16px;
            box-shadow: 0 8px 26px rgba(18,52,109,0.06);
            transition: transform .2s, box-shadow .2s;
        }
        .mini-card:hover { transform: translateY(-6px); box-shadow: 0 18px 44px rgba(18,52,109,0.1); }
        .mini-card h6 { margin:0; color:var(--muted); font-weight:700; }
        .mini-card .value { font-size:28px; font-weight:800; color:var(--blue1); margin-top:8px; }

        .graph-row { margin-top:22px; display:flex; gap:18px; flex-wrap:wrap; }
        .graph-card {
            flex:1 1 48%;
            background:var(--card);
            border-radius:14px;
            padding:18px;
            box-shadow: 0 12px 34px rgba(18,52,109,0.06);
        }
        .graph-card h5 { margin:0 0 8px 0; color:var(--blue2); font-weight:700; }

        .insight {
            margin-top:18px;
            display:flex;
            gap:18px;
            flex-wrap:wrap;
        }
        .insight .card {
            flex:1 1 48%;
            border-radius:12px;
            padding:14px;
            background:var(--card);
            box-shadow: 0 8px 28px rgba(18,52,109,0.05);
        }

        /* leaderboard */
        .leaderboard { display:flex; flex-direction:column; gap:12px; padding-top:8px; }
        .leader-item {
            display:flex;
            align-items:center;
            gap:12px;
            padding:10px;
            border-radius:10px;
            background: linear-gradient(90deg, rgba(31,78,163,0.04), rgba(18,52,109,0.02));
        }
        .medal { width:46px; height:46px; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-weight:800; box-shadow: 0 6px 20px rgba(18,52,109,0.08); }
        .medal.gold { background: linear-gradient(45deg,#ffca3a,#ffb703); color:#2b2b2b; }
        .medal.silver { background: linear-gradient(45deg,#cfcfcf,#bdbdbd); color:#1b1b1b; }
        .medal.bronze { background: linear-gradient(45deg,#d58a52,#c96f3b); color:#1b1b1b; }

        .leader-info { flex:1; }
        .leader-title { font-weight:700; color:var(--blue2); }
        .leader-sub { font-size:13px; color:var(--muted); }

        /* comments bubble style */
        .comments-wrap { display:flex; flex-direction:column; gap:12px; margin-top:12px; }
        .comment-bubble {
            max-width:95%;
            background: var(--glass);
            padding:12px 14px;
            border-radius:16px;
            box-shadow: 0 6px 20px rgba(18,52,109,0.05);
            position:relative;
            border-left:4px solid var(--blue1);
        }
        .comment-meta { display:flex; gap:10px; font-size:13px; color:var(--muted); margin-top:8px; }
        .comment-count { font-weight:700; color:var(--blue2); }

        /* small responsive */
        @media (max-width: 900px) {
            .mini-card { flex:1 1 100%; }
            .graph-card { flex:1 1 100%; }
            .insight .card { flex:1 1 100%; }
            .leaderboard { align-items:stretch; }

            .sidebar { width:72px; padding:14px; }
            .content-wrapper { margin-left: 88px; padding: 14px; }
        }

    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="brand">
        <div class="logo">
            <img src="<?php echo base_url('assets/logo.png'); ?>" alt="logo" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div>
            <div class="title">Admin Panel</div>
            <div class="sub">Sistem Survei SKAM</div>
        </div>
    </div>

    <nav class="nav-menu">
        <a href="<?= site_url('admin') ?>" class="menu-item <?= ($active=='dashboard'?'active':'') ?>">
            <i class="fa fa-home"></i> <span> Dashboard</span>
        </a>

        <a href="<?= site_url('admin/rekap') ?>" class="menu-item <?= ($active=='rekap'?'active':'') ?>">
            <i class="fa fa-file-lines"></i> <span> Rekap Laporan</span>
        </a>

        <a href="<?= site_url('admin/grafik') ?>" class="menu-item <?= ($active=='grafik'?'active':'') ?>">
            <i class="fa fa-chart-pie"></i> <span> Grafik</span>
        </a>
    </nav>

    <div class="nav-bottom">
        <a href="<?= site_url('auth/logout') ?>" class="menu-item" style="color:#d64545;">
            <i class="fa fa-sign-out-alt"></i> <span> Logout</span>
        </a>
    </div>
</div>


<!-- CONTENT WRAPPER (so sidebar doesn't cover content) -->
<div class="content-wrapper">

<div class="container container-xl mt-4">

    <div class="title-box">
        <h3><i class="fa fa-chart-line me-2"></i> Grafik — Analisis Aspek</h3>
        <p>Visualisasi dan insight otomatis berdasarkan hasil survei. Gunakan informasi ini untuk prioritas perbaikan layanan SKAM.</p>
    </div>

    <?php
        // Safely prepare variables (fallbacks if controller didn't provide)
        $chart = isset($chart) && is_array($chart) ? $chart : (isset($chart) && is_object($chart) ? (array)$chart : []);
        $total_survei = isset($total_survei) ? intval($total_survei) : (is_array($chart) ? array_sum(array_map(function($c){ return isset($c->jumlah)?intval($c->jumlah):0; }, $chart)) : 0);
        $unique_comments = isset($unique_comments) ? $unique_comments : [];
        $aspek_sorted = isset($aspek_sorted) ? $aspek_sorted : [];

        // labels & values for JS
        $labels = [];
        $values = [];
        foreach ($chart as $c) {
            $labels[] = isset($c->nama_aspek) ? $c->nama_aspek : 'Aspek';
            $values[] = isset($c->rata) ? floatval($c->rata) : 0;
        }

        // compute average overall and top/bottom (fallback)
        $avg_overall = count($values) ? round(array_sum($values) / count($values), 2) : 0;
        if (empty($aspek_sorted) && !empty($chart)) {
            // derive aspek_sorted from chart if not provided
            $tmp = $chart;
            usort($tmp, function($a,$b){ return ($b->rata ?? 0) <=> ($a->rata ?? 0); });
            $aspek_sorted = $tmp;
        }
        // top 3 and bottom 3
        $top3 = array_slice($aspek_sorted, 0, 3);
        $bottom3 = array_slice(array_reverse($aspek_sorted), 0, 3);
    ?>

    <!-- TOP MINI STATS -->
    <div class="top-row">
        <div class="mini-card">
            <h6>Total Survei</h6>
            <div class="value"><?= $total_survei ?></div>
            <div class="text-muted" style="margin-top:8px;">Total respons terkumpul</div>
        </div>

        <div class="mini-card">
            <h6>Rata-rata Keseluruhan</h6>
            <div class="value" style="color: #0b8a5f;"><?= $avg_overall ?></div>
            <div class="text-muted" style="margin-top:8px;">Rata-rata nilai antar aspek</div>
        </div>

        <div class="mini-card">
            <h6>Aspek Unggulan</h6>
            <div class="value"><?= !empty($top3) ? (htmlspecialchars($top3[0]->nama_aspek)) : '-' ?></div>
            <div class="text-muted" style="margin-top:8px;">Aspek dengan nilai tertinggi</div>
        </div>
    </div>

    <!-- GRAPHS -->
    <div class="graph-row">
        <div class="graph-card">
            <h5><i class="fa fa-chart-pie me-1"></i> Diagram Persentase</h5>
            <div style="height:380px;">
                <canvas id="chartPie"></canvas>
            </div>
        </div>

        <div class="graph-card">
            <h5><i class="fa fa-chart-bar me-1"></i> Batang & Garis </h5>
            <div style="height:380px;">
                <canvas id="chartBarLine"></canvas>
            </div>
        </div>
    </div>

    <!-- INSIGHTS: leaderboard + comments -->
    <div class="insight">
        <div class="card">
            <h5 class="mb-3" style="color:var(--blue2);"><i class="fa fa-trophy me-2"></i> Leaderboard Aspek (Top 3)</h5>

            <div class="leaderboard">
                <?php
                    $medals = ['gold','silver','bronze'];
                    for ($i=0; $i<3; $i++):
                        $item = isset($aspek_sorted[$i]) ? $aspek_sorted[$i] : null;
                ?>
                    <div class="leader-item">
                        <div class="medal <?= $medals[$i] ?>">
                            <?= $i==0? '🥇' : ($i==1? '🥈' : '🥉') ?>
                        </div>
                        <div class="leader-info">
                            <div class="leader-title"><?= $item ? htmlspecialchars($item->nama_aspek) : '-' ?></div>
                            <div class="leader-sub"><?= $item ? 'Rata-rata: '.round($item->rata,2) : '' ?></div>
                        </div>
                        <div style="font-weight:800; color:var(--blue1);"><?= $item ? round($item->rata,2) : '-' ?></div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <div class="card">
            <h5 class="mb-3" style="color:var(--blue2);"><i class="fa fa-comments me-2"></i> Komentar </h5>

            <div class="comments-wrap">
                <?php if (!empty($unique_comments)): ?>
                    <?php foreach ($unique_comments as $uc): ?>
                        <?php
                            $kom = isset($uc->komentar) ? trim($uc->komentar) : '';
                            $jum = isset($uc->jumlah) ? intval($uc->jumlah) : 0;
                            if ($kom === '') continue;
                        ?>
                        <div class="comment-bubble">
                            <div style="font-weight:700; color:var(--blue2);"><?= htmlspecialchars($kom) ?></div>
                            <div class="comment-meta">
                                <div><i class="fa fa-user"></i> <small class="text-muted">Pengguna</small></div>
                                
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="comment-bubble">
                        <div style="font-weight:700; color:var(--muted);">Belum ada komentar.</div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- FOOTER NOTE -->
    <div style="margin-top:18px; text-align:center; color:var(--muted);">
        <small>© <?= date('Y') ?> Politeknik Negeri Lampung — Visualisasi & Insight Survei SKAM</small>
    </div>

</div> <!-- end container -->
</div> <!-- end content-wrapper -->

<script>
    // prepare data from PHP
    const labels = <?= json_encode($labels, JSON_HEX_TAG); ?>;
    const values = <?= json_encode($values, JSON_HEX_TAG); ?>;

    // colors (blue palette)
    const bgColors = [
        '#1f4ea3','#3d6fe0','#6a92ff','#94b7ff','#cfdfff','#e9f2ff','#bdd6ff','#9fbfff'
    ];

    // PIE CHART
    const pieCtx = document.getElementById('chartPie').getContext('2d');
    const pieChart = new Chart(pieCtx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: bgColors,
                borderColor: '#fff',
                borderWidth: 2,
                hoverOffset: 12
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'right', labels: { usePointStyle: true, padding:12 } },
                tooltip: { padding:10 }
            }
        }
    });

    // BAR + LINE COMBO
    const comboCtx = document.getElementById('chartBarLine').getContext('2d');

new Chart(comboCtx, {
    data: {
        labels: labels,
        datasets: [
            {
                type: 'bar',
                label: 'Rata-rata Aspek',
                data: values,
                backgroundColor: 'rgba(31,78,163,0.85)',
                borderRadius: 10,
                categoryPercentage: 0.65,
                barPercentage: 0.7
            },
            {
                type: 'line',
                label: 'Trend Nilai',
                data: values,
                borderColor: '#ffb703',
                backgroundColor: 'rgba(255,183,3,0.15)',
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#ffb703',
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: {
                    maxRotation: 0,
                    minRotation: 0,
                    color: '#334'
                }
            },
            y: {
                beginAtZero: true,
                suggestedMax: 5,
                ticks: {
                    stepSize: 1,
                    color: '#334'
                },
                grid: {
                    color: 'rgba(0,0,0,0.06)'
                }
            }
        },
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    usePointStyle: true,
                    padding: 16
                }
            },
            tooltip: {
                padding: 12,
                backgroundColor: '#12346d',
                titleColor: '#fff',
                bodyColor: '#fff'
            }
        }
    }
});

    // small UI niceties: animate scroll to insights when clicking a chart segment
    pieChart.canvas.addEventListener('click', function(evt){
        const points = pieChart.getElementsAtEventForMode(evt, 'nearest', { intersect: true }, true);
        if (points.length) {
            // scroll to insights
            $('html, body').animate({ scrollTop: $('.insight').offset().top - 80 }, 500);
        }
    });

</script>

</body>
</html>
