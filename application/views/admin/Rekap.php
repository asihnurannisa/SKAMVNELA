<?php
// application/views/admin/Rekap.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan Survei — Admin</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --blue1: #1f4ea3;
            --blue2: #12346d;
            --bg: #f5f8ff;
            --card: #ffffff;
            --muted: #6b7280;
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family:'Poppins',sans-serif;
            background: linear-gradient(180deg,#f7f9ff,#eef3ff);
            color:#122;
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
        .brand{display:flex;align-items:center;gap:12px}
        .brand .logo{width:56px;height:56px;border-radius:12px;overflow:hidden;box-shadow:0 8px 20px rgba(18,52,109,0.12)}
        .brand .title{font-size:18px;font-weight:700;color:var(--blue2)}
        .brand .sub{font-size:12px;color:var(--muted);margin-top:-4px}

        .nav-menu{margin-top:6px;display:flex;flex-direction:column;gap:8px}
        .menu-item{
            display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;
            color:var(--blue2);font-weight:600;text-decoration:none;transition:all .18s ease;
        }
        .menu-item i{width:22px;color:var(--blue1)}
        .menu-item:hover{transform:translateX(6px);background:rgba(31,78,163,0.06);color:var(--blue1)}
        .menu-item.active{background:linear-gradient(90deg,var(--blue1),var(--blue2));color:#fff;box-shadow:0 12px 34px rgba(18,52,109,0.16)}

        .nav-bottom{margin-top:auto}
        .logout-link{display:flex;align-items:center;gap:10px;color:#d64545;font-weight:700;text-decoration:none;padding:10px;border-radius:10px}
        .logout-link:hover{background:rgba(214,69,69,0.06)}

        /* MAIN */
        .main {
            margin-left: 280px;
            padding: 30px 44px;
            min-height: 100vh;
        }

        .title-box{
            background:var(--card);
            padding:20px 22px;
            border-radius:14px;
            box-shadow:0 10px 30px rgba(18,52,109,0.06);
            border-left:6px solid var(--blue1);
        }
        .title-box h3{margin:0;color:var(--blue2);font-weight:700}
        .title-box p{margin:6px 0 0 0;color:var(--muted)}

        .top-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:20px}
        .mini-card{
            background:var(--card);padding:18px;border-radius:12px;
            box-shadow:0 8px 26px rgba(18,52,109,0.06);transition:transform .18s;
        }
        .mini-card:hover{transform:translateY(-6px)}
        .mini-card h6{margin:0;color:var(--muted);font-weight:700}
        .mini-card .big{font-size:28px;font-weight:800;color:var(--blue1);margin-top:8px}

        /* Controls */
        .controls{
            display:flex;gap:12px;align-items:center;margin-top:22px;margin-bottom:12px;flex-wrap:wrap;
        }
        .search-input{width:380px}
        .small-btn{padding:8px 12px;border-radius:10px}

        /* Table */
        .table-wrap{
            margin-top:12px;background:linear-gradient(180deg,#fff,#fbfdff);
            border-radius:12px;padding:14px;box-shadow:0 12px 36px rgba(18,52,109,0.06);
        }
        .table thead th{vertical-align:middle;background:linear-gradient(90deg,var(--blue1),var(--blue2));color:#fff;border-bottom:0}
        .table tbody tr:hover{background:rgba(31,78,163,0.04)}
        .badge-rating{background:var(--blue1);color:#fff;padding:6px 12px;border-radius:10px;font-weight:700}

        /* Footer */
        .page-footer{margin-top:26px;color:var(--muted);font-size:13px;text-align:center;padding:18px 0}

        /* Responsive */
        @media (max-width: 990px){
            .main{margin-left:72px;padding:18px}
            .brand .title,.brand .sub,.menu-item span{display:none}
            .top-cards{grid-template-columns:1fr}
            .search-input{width:100%}
        }
    </style>
</head>
<body>

<?php
// Safe-fallbacks so view won't break if controller sends nothing
$list_survei = isset($list_survei) && is_array($list_survei) ? $list_survei : (is_object($list_survei) ? (array)$list_survei : (array)[]);
$total_entries = count($list_survei);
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


<!-- MAIN CONTENT -->
<div class="main">

    <!-- TITLE -->
    <div class="title-box">
        <h3><i class="fa fa-file-alt me-2"></i> Rekap Laporan Survei</h3>
        <p>Halaman ini menampilkan daftar lengkap hasil survei yang masuk. Admin dapat melihat detail setiap aspek, mengevaluasi kualitas layanan, dan mengekspor data.</p>
    </div>

    <!-- TOP STATS -->
    <div class="top-cards">
        <div class="mini-card">
            <h6>Total Survei Masuk</h6>
            <div class="big"><?= $total_entries ?></div>
            <div class="text-muted" style="margin-top:8px">Ringkasan keseluruhan survei</div>
        </div>

        <div class="mini-card">
            <h6>Rata-rata Rating</h6>
            <?php
                $sum = 0; $countRating = 0;
                foreach($list_survei as $r){
                    if(isset($r->rating) && is_numeric($r->rating)){ $sum += floatval($r->rating); $countRating++; }
                }
                $avg = $countRating ? round($sum / $countRating, 1) : 0;
            ?>
            <div class="big" style="color:#0b8a5f"><?= $avg ?></div>
            <div class="text-muted" style="margin-top:8px">Rata-rata antar aspek</div>
        </div>

        <div class="mini-card">
            <h6>Aspek Populer</h6>
            <?php
                $hits = [];
                foreach($list_survei as $r){
                    $key = isset($r->nama_aspek) ? $r->nama_aspek : 'Lainnya';
                    if(!isset($hits[$key])) $hits[$key] = 0;
                    $hits[$key]++;
                }
                arsort($hits);
                $popular = !empty($hits) ? array_key_first($hits) : '-';
            ?>
            <div class="big"><?= htmlspecialchars($popular) ?></div>
            <div class="text-muted" style="margin-top:8px">Aspek Penilaian Terbaik</div>
        </div>
    </div>

    <!-- CONTROLS -->
    <div class="controls">
        <input id="qSearch" type="text" class="form-control search-input" placeholder="Cari berdasarkan aspek / komentar / tanggal..." />
        <input id="dateFilter" type="date" class="form-control small-btn" style="width:200px" />
        <button id="clearFilters" class="btn btn-outline-secondary small-btn">Clear</button>

        <div style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;">
            <button id="exportCsv" class="btn btn-outline-success small-btn"><i class="fa fa-file-csv"></i> Export CSV</button>
            <button id="exportPdf" class="btn btn-outline-primary small-btn"><i class="fa fa-file-pdf"></i> Export PDF</button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-wrap">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
            <div style="display:flex;align-items:center;gap:12px">
                <h5 style="margin:0;color:var(--blue2)"><i class="fa fa-table me-2"></i> Data Survei</h5>
                <div style="background:rgba(18,52,109,0.06); padding:6px 10px; border-radius:999px; color:var(--blue2); font-weight:700">
                    <?= $total_entries ?> entri
                </div>
            </div>
            <div style="color:var(--muted);font-size:13px">Terakhir diperbarui: <?= date('d M Y, H:i'); ?> WIB</div>
        </div>

        <div style="overflow:auto">
            <table id="surveiTable" class="table table-hover table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:64px" class="text-center">No</th>
                        <th style="width:160px">Tanggal</th>
                        <th>Aspek</th>
                        <th style="width:90px" class="text-center">Rating</th>
                        <th>Komentar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($list_survei)): $no = 1; foreach($list_survei as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= isset($row->tanggal) ? htmlspecialchars($row->tanggal) : '-' ?></td>
                        <td><?= isset($row->nama_aspek) ? htmlspecialchars($row->nama_aspek) : '-' ?></td>
                        <td class="text-center"><span class="badge-rating"><?= isset($row->rating) ? htmlspecialchars($row->rating) : '-' ?></span></td>
                        <td><?= isset($row->komentar) ? htmlspecialchars($row->komentar) : '-' ?></td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data survei.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="page-footer">© <?= date('Y') ?> Sistem Survei Kepuasan — Rekap Admin</div>

</div>
<!-- END MAIN -->

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Filter table by search and date
    function filterTable(){
        const q = $('#qSearch').val().toLowerCase();
        const date = $('#dateFilter').val();
        $('#surveiTable tbody tr').each(function(){
            const cols = $(this).children();
            const tanggal = $(cols[1]).text().toLowerCase();
            const aspek = $(cols[2]).text().toLowerCase();
            const komentar = $(cols[4]).text().toLowerCase();

            let match = true;
            if(q){
                match = (tanggal.indexOf(q) !== -1) || (aspek.indexOf(q) !== -1) || (komentar.indexOf(q) !== -1);
            }
            if(date){
                match = match && (tanggal.indexOf(date) !== -1);
            }
            $(this).toggle(match);
        });
    }

    $('#qSearch').on('input', filterTable);
    $('#dateFilter').on('change', filterTable);
    $('#clearFilters').on('click', function(){
        $('#qSearch').val(''); $('#dateFilter').val(''); filterTable();
    });

    // Export visible rows to CSV
    function tableToCSV(filename='survei_export.csv'){
        const rows = [];
        $('#surveiTable thead tr').each(function(){
            const cols = $(this).find('th').map(function(){ return $(this).text().trim(); }).get();
            rows.push(cols.join(','));
        });
        $('#surveiTable tbody tr:visible').each(function(){
            const cols = $(this).find('td').map(function(){
                let txt = $(this).text().trim().replace(/(\r\n|\n|\r)/gm, " ");
                if(txt.indexOf(',') !== -1) txt = '"' + txt.replace(/"/g,'""') + '"';
                return txt;
            }).get();
            rows.push(cols.join(','));
        });
        const csv = rows.join('\n');
        const blob = new Blob([csv], {type:'text/csv;charset=utf-8;'});
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    $('#exportCsv').on('click', function(){ tableToCSV(); });

    // Export simple PDF via print
    $('#exportPdf').on('click', function(){
        const w = window.open('', '_blank');
        const html = `
            <html><head><title>Data Survei</title>
            <style>
                body{font-family:Arial, sans-serif;padding:20px}
                table{width:100%;border-collapse:collapse}
                th,td{border:1px solid #ccc;padding:8px;text-align:left}
                th{background:#1f4ea3;color:#fff}
            </style></head><body>
            <h3>Data Survei — <?= date('d M Y, H:i') ?></h3>
            ${document.querySelector('#surveiTable').outerHTML}
            </body></html>`;
        w.document.write(html);
        w.document.close();
        setTimeout(()=>w.print(), 300);
    });

</script>
</body>
</html>
