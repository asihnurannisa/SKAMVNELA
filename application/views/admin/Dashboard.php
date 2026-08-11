<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Dashboard Admin — Sistem Survei SKAM</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- jQuery (for convenience) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        :root {
            --blue1: #1f4ea3;
            --blue2: #12346d;
            --bg: #f5f8ff;
            --card-bg: #ffffff;
            --muted: #6b7280;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: #123;
            margin: 0;
        }

        /* SIDEBAR */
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
        .brand {
            display:flex; 
            align-items:center; 
            gap:12px;
        }
        .brand .logo {
            width:54px; 
            height:54px; 
            border-radius:10px; 
            overflow:hidden;
            box-shadow: 0 8px 20px rgba(18,52,109,0.12);
        }
        .brand .title {
            font-size:18px; 
            font-weight:700; 
            color:var(--blue2);
        }
        .brand .sub { 
            font-size:12px; 
            color:var(--muted); 
            margin-top:-4px; 
        }

        .nav-menu { 
            margin-top: 6px; 
            display:flex; 
            flex-direction:column; 
            gap:6px; 
        }
        .menu-item {
            display:flex; 
            align-items:center; 
            gap:12px;
            padding:12px 14px; 
            border-radius:12px; 
            color:var(--blue2);
            font-weight:600; 
            text-decoration:none;
            transition: all .18s ease;
        }
        .menu-item i { 
            width:20px; 
            font-size:16px; 
            color:var(--blue1); 
        }
        .menu-item:hover { 
            transform: translateX(6px); 
            background: rgba(31,78,163,0.06); 
            color:var(--blue1); 
        }

        .menu-item.active {
            background: linear-gradient(90deg, rgba(31,78,163,0.95), rgba(18,52,109,0.95));
            color: white; 
            box-shadow: 0 12px 34px rgba(18,52,109,0.16);
        }

        .sidebar .nav-bottom { 
            margin-top:auto; 
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 260px;
            padding: 30px 42px;
            min-height: 100vh;
            transition: margin .2s;
        }

        .header {
            display:flex; 
            align-items:center; 
            justify-content:space-between; 
            gap:16px;
        }
        .header-left {
            display:flex; 
            flex-direction:column; 
            gap:8px;
        }
        .page-title {
            font-size:28px; 
            font-weight:700; 
            color:var(--blue2);
        }
        .page-sub {
            color:var(--muted); 
            font-size:14px;
        }

        .header-right {
            display:flex; gap:12px; align-items:center;
        }

        .card-stats {
            display:grid;
            grid-template-columns: repeat(3, 1fr);
            gap:18px;
            margin-top:20px;
        }
        .stat-card {
            background: var(--card-bg);
            border-radius:14px;
            padding:18px 20px;
            box-shadow: 0 12px 32px rgba(18,52,109,0.06);
            transition: transform .18s, box-shadow .18s;
        }
        .stat-card:hover { 
            transform: translateY(-6px); 
            box-shadow: 0 20px 48px rgba(18,52,109,0.10); 
        }
        .stat-label { 
            font-size:13px; 
            color:var(--muted); 
            font-weight:600; 
        }
        .stat-value { 
            font-size:34px; 
            font-weight:800; 
            color:var(--blue1); 
            margin-top:6px; 
        }

        .welcome {
            margin-top:18px;
            background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(250,250,252,0.95));
            border-radius: 14px; 
            padding:18px;
            box-shadow: 0 8px 28px rgba(18,52,109,0.04);
            display:flex; 
            align-items:center; 
            justify-content:space-between; 
            gap:16px;
        }
        .welcome .left { 
            max-width: 78%; 
        }
        .welcome h5 { 
            margin:0; 
            color:var(--blue2); 
            font-weight:700; 
        }
        .welcome p { 
            margin:4px 0 0 0; 
            color:var(--muted); 
        }
        .welcome .meta { 
            font-size:13px; 
            color:#6b7280; 
            margin-top:10px; 
        }

        /* SEARCH + ACTIONS */
        .tools {
            display:flex; 
            gap:12px; 
            align-items:center; 
            margin-top:22px; 
            margin-bottom:12px;
        }
        .search-input { 
            width:380px; 
        }
        .small-btn { 
            padding:8px 12px; 
            border-radius:10px; 
        }

        /* TABLE AREA */
        .table-wrap {
            margin-top:14px;
            background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(250,250,252,0.98));
            border-radius: 14px;
            padding:16px;
            box-shadow: 0 12px 36px rgba(18,52,109,0.06);
        }
        .table thead th { 
            vertical-align: middle;
        }
        .table thead { 
            background: linear-gradient(90deg,var(--blue1),var(--blue2)) !important; 
            color:white; 
            border-bottom:0; 
        }
        .table tbody tr:hover { 
            background: rgba(31,78,163,0.04); 
        }

        /* responsive */
        @media (max-width: 980px) {
            .card-stats { grid-template-columns: repeat(1, 1fr); }
            .search-input { width:100%; }
            .sidebar { width: 72px; padding: 18px 8px; }
            .brand .title, .brand .sub, .menu-item span { display:none; }
            .main { margin-left:72px; padding: 20px; }
        }

        /* footer */
        .page-footer { 
            margin-top: 26px; 
            color:var(--muted); 
            font-size:13px; 
            text-align:center; 
            padding:18px 0; }

        /* tiny badge */
        .badge-muted { 
            background: rgba(18,52,109,0.08); 
            color:var(--blue2); 
            padding:6px 10px; 
            border-radius:999px; 
            font-weight:700; 
            font-size:13px; }

        /* dark mode support (toggle will add .dark on body) */
        body.dark { background: #0b1220; color: #ddd; }
        body.dark .sidebar { background: linear-gradient(180deg, rgba(8,18,47,0.9), rgba(5,10,30,0.95)); border-right: 1px solid rgba(255,255,255,0.03); }
        body.dark .main { background: transparent; }
        body.dark .stat-card, body.dark .welcome, body.dark .table-wrap { background: #071022; box-shadow: none; border: 1px solid rgba(255,255,255,0.03); }
        body.dark .table thead { background: linear-gradient(90deg,#0e2b6a,#07183b) !important; }
    </style>
</head>
<body>

<?php
// Prepare chart data by aggregating $list_survei per aspek (safe even if empty)
$aspek_counts = [];
if (!empty($list_survei)) {
    foreach ($list_survei as $r) {
        $label = isset($r->nama_aspek) ? $r->nama_aspek : 'Lainnya';
        if (!isset($aspek_counts[$label])) $aspek_counts[$label] = 0;
        $aspek_counts[$label]++;
    }
}
$chart_labels = array_keys($aspek_counts);
$chart_values = array_values($aspek_counts);
?>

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

<!-- MAIN -->
<div class="main">

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <div class="page-title">Dashboard Admin Survei</div>
            <div class="page-sub">Kelola data, tinjau laporan, dan tingkatkan mutu pelayanan SKAM</div>
        </div>

        <div class="header-right">
            <div class="badge-muted">Last update: <?= date('d M Y, H:i'); ?> WIB</div>

            <div class="d-flex align-items-center gap-2">
                <button id="darkToggle" class="btn small-btn btn-outline-secondary" title="Toggle dark mode">
                    <i class="fa fa-moon"></i>
                </button>

                <div class="dropdown">
                    <button class="btn small-btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="fa fa-user-circle"></i> <?= $this->session->userdata('admin_name'); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Profil</a></li>
                        <li><a class="dropdown-item" href="<?= site_url('admin/logout') ?>">Keluar</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- WELCOME & STATS -->
    <div class="welcome mt-3">
        <div class="left">
            <h5>Selamat Datang, <?= $this->session->userdata('admin_name'); ?> 👋</h5>
            <p>Kelola hasil survei untuk membantu pengambilan keputusan dan perbaikan layanan. Data terkumpul membantu membuat kebijakan yang tepat dan responsif.</p>
            <div class="meta">“Pelayanan terbaik lahir dari evaluasi yang konsisten.”</div>
        </div>

        <div style="width: 320px;">
            <canvas id="miniChart" width="320" height="160"></canvas>
        </div>
    </div>

    <!-- CARDS -->
    <div class="card-stats mt-4">
        <div class="stat-card">
            <div class="stat-label">Total Survei Masuk</div>
            <div class="stat-value"><?= $total_survei ?></div>
            <div class="text-muted" style="margin-top:8px; font-size:13px;">Ringkasan keseluruhan survei</div>
        </div>

        <div class="stat-card">
            <?php
                // avg rating calculation (safe)
                $avg = 0;
                $countRatings = 0;
                if (!empty($list_survei)) {
                    foreach ($list_survei as $r) {
                        if (isset($r->rating) && is_numeric($r->rating)) {
                            $avg += floatval($r->rating);
                            $countRatings++;
                        }
                    }
                }
                $avg_val = $countRatings ? round($avg / $countRatings, 1) : '-';
            ?>
            <div class="stat-label">Rata-rata Rating</div>
            <div class="stat-value"><?= $avg_val ?></div>
            <div class="text-muted" style="margin-top:8px; font-size:13px;">Berdasarkan seluruh respons</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Aspek Dinilai</div>
            <div class="stat-value"><?= count($chart_labels) ?></div>
            <div class="text-muted" style="margin-top:8px; font-size:13px;">Aspek yang tercatat di survei</div>
        </div>
    </div>

    <!-- TOOLS -->
    <div class="tools">
        <input id="searchBox" class="form-control search-input" placeholder="Cari berdasarkan aspek / komentar / tanggal..." />
        <input id="dateFilter" type="date" class="form-control" style="width:200px;" />
        <button id="clearFilters" class="btn btn-outline-secondary small-btn">Clear</button>

        <div style="margin-left:auto; display:flex; gap:8px;">
            <button id="exportCsv" class="btn btn-outline-success small-btn"><i class="fa fa-file-csv"></i> Export CSV</button>
            <button id="downloadPdf" class="btn btn-outline-primary small-btn"><i class="fa fa-file-pdf"></i> Export PDF</button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-wrap">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
            <div style="display:flex; align-items:center; gap:12px;">
                <h5 style="margin:0; color:var(--blue2)"><i class="fa fa-table me-2"></i> Data Survei</h5>
                <div class="badge-muted"><?= !empty($list_survei) ? count($list_survei) . ' entri' : '0 entri' ?></div>
            </div>
            <div style="font-size:13px; color:var(--muted);">Terakhir diperbarui: <?= date('d M Y, H:i'); ?> WIB</div>
        </div>

        <div style="overflow:auto;">
            <table id="surveiTable" class="table table-hover table-bordered align-middle">
                <thead class="">
                    <tr>
                        <th style="width:64px;" class="text-center">No</th>
                        <th style="width:160px;">Tanggal</th>
                        <th>Aspek</th>
                        <th style="width:90px;" class="text-center">Rating</th>
                        <th>Komentar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($list_survei)): ?>
                        <?php $no = 1; foreach ($list_survei as $row): ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= isset($row->tanggal) ? $row->tanggal : '-' ?></td>
                                <td><?= isset($row->nama_aspek) ? $row->nama_aspek : '-' ?></td>
                                <td class="text-center fw-bold text-primary"><?= isset($row->rating) ? $row->rating : '-' ?></td>
                                <td><?= isset($row->komentar) ? htmlspecialchars($row->komentar) : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data survei.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="page-footer">© <?= date('Y') ?> Politeknik Negeri Lampung — Sistem Survei Kepuasan. Semua perubahan dicatat untuk audit.</div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ====== Dark Mode Toggle ======
    $('#darkToggle').on('click', function(){
        $('body').toggleClass('dark');
        // change icon
        $(this).find('i').toggleClass('fa-moon fa-sun');
    });

    // ====== Mini chart (aspek counts) ======
    const ctx = document.getElementById('miniChart').getContext('2d');
    const chartLabels = <?= json_encode($chart_labels, JSON_HEX_TAG); ?>;
    const chartValues = <?= json_encode($chart_values, JSON_HEX_TAG); ?>;

    const miniChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: chartLabels,
            datasets: [{
                data: chartValues,
                backgroundColor: [
                    'rgba(31,78,163,0.95)',
                    'rgba(18,52,109,0.95)',
                    'rgba(93,164,224,0.9)',
                    'rgba(52,120,232,0.9)',
                    'rgba(135,170,255,0.9)'
                ],
                hoverOffset: 8,
                borderWidth: 0
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            maintainAspectRatio: false,
            cutout: '60%'
        }
    });

    // ====== Search & Filter Table ======
    function filterTable() {
        const q = $('#searchBox').val().toLowerCase();
        const date = $('#dateFilter').val();
        $('#surveiTable tbody tr').each(function(){
            const cols = $(this).children();
            const tanggal = $(cols[1]).text().toLowerCase();
            const aspek = $(cols[2]).text().toLowerCase();
            const komentar = $(cols[4]).text().toLowerCase();
            let match = true;

            if (q) {
                match = (tanggal.indexOf(q) !== -1) || (aspek.indexOf(q) !== -1) || (komentar.indexOf(q) !== -1);
            }
            if (date) {
                match = match && (tanggal.indexOf(date) !== -1);
            }

            $(this).toggle(match);
        });
    }

    $('#searchBox').on('input', filterTable);
    $('#dateFilter').on('change', filterTable);
    $('#clearFilters').on('click', function(){
        $('#searchBox').val(''); $('#dateFilter').val('');
        filterTable();
    });

    // ====== Export Table CSV ======
    function tableToCSV(filename = 'survei_export.csv') {
        const rows = [];
        $('#surveiTable thead tr').each(function(){
            const cols = $(this).find('th').map(function(){ return $(this).text().trim(); }).get();
            rows.push(cols.join(','));
        });
        $('#surveiTable tbody tr:visible').each(function(){
            const cols = $(this).find('td').map(function(){
                // escape commas
                let txt = $(this).text().trim().replace(/(\r\n|\n|\r)/gm, " ");
                if (txt.indexOf(',') !== -1) txt = '"' + txt.replace(/"/g, '""') + '"';
                return txt;
            }).get();
            rows.push(cols.join(','));
        });
        const csv = rows.join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement("a");
        const url = URL.createObjectURL(blob);
        link.setAttribute("href", url);
        link.setAttribute("download", filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    $('#exportCsv').on('click', function(){ tableToCSV(); });

    // ====== Export to PDF (simple print-friendly) ======
    $('#downloadPdf').on('click', function(){
        // create a printable window
        const w = window.open('', '_blank');
        const html = `
            <html><head><title>Export Data Survei</title>
            <style>
                body{font-family: Arial, sans-serif; padding:20px;}
                table{width:100%; border-collapse:collapse;}
                th,td{border:1px solid #ccc; padding:8px; text-align:left;}
                th{background:#1f4ea3; color:white;}
            </style>
            </head><body>
            <h3>Data Survei — <?= date('d M Y, H:i'); ?></h3>
            ${document.querySelector('#surveiTable').outerHTML}
            </body></html>`;
        w.document.write(html);
        w.document.close();
        w.focus();
        setTimeout(()=>{ w.print(); }, 500);
    });

    // ====== Small toast on load ======
    $(function(){
        setTimeout(() => {
            Toastify({
                text: "Dashboard siap — data terakhir diperbarui <?= date('d M Y, H:i'); ?>",
                duration: 3500,
                close: true,
                gravity: "top",
                position: "right",
                style: { background: "linear-gradient(90deg,#1f4ea3,#12346d)", color: "#fff", borderRadius: "8px" }
            }).showToast();
        }, 800);
    });

    // Simple Toast helper (lightweight, no external lib)
    (function(window){
        function Toastify(opts){
            this.opts = opts || {};
            this.showToast = function(){
                const container = document.createElement('div');
                container.style.position = 'fixed';
                container.style[this.opts.gravity === 'top' ? 'top' : 'bottom'] = '20px';
                container.style[this.opts.position === 'left' ? 'left' : 'right'] = '20px';
                container.style.zIndex = 11000;
                const box = document.createElement('div');
                box.style.background = this.opts.style && this.opts.style.background ? this.opts.style.background : '#333';
                box.style.color = this.opts.style && this.opts.style.color ? this.opts.style.color : '#fff';
                box.style.padding = '12px 18px';
                box.style.borderRadius = '8px';
                box.style.boxShadow = '0 8px 30px rgba(0,0,0,0.12)';
                box.style.fontWeight = 600;
                box.innerHTML = this.opts.text || '';
                container.appendChild(box);
                document.body.appendChild(container);
                if (this.opts.duration && this.opts.duration > 0) {
                    setTimeout(()=>{ document.body.removeChild(container); }, this.opts.duration);
                }
            }
        }
        window.Toastify = Toastify;
    })(window);

</script>

</body>
</html>
