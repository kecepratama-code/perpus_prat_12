<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Perpustakaan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background-color: #f4f6f9; margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { height: 100vh; width: 250px; position: fixed; top: 0; left: 0; background: #2f3e4e; color: white; padding-top: 20px; z-index: 1000; }
        .sidebar h4 { font-weight: 700; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 12px 25px; display: block; transition: 0.3s; }
        .sidebar a:hover { background: #1f2a36; color: white; border-left: 4px solid #3498db; }
        .sidebar a.active { background: #3498db; color: white; border-left: 4px solid #2980b9; }
        .main-content { margin-left: 250px; padding: 25px; }
        .topbar { background: white; padding: 15px 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        
        /* Statistik Card */
        .card-stats { border: none; border-radius: 12px; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .card-stats:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .icon-box { width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; border-radius: 50%; color: white; font-size: 20px; }

        /* PERBAIKAN DI SINI: Membatasi tinggi card grafik */
        .card-chart { 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
            background: white; 
            padding: 20px; 
            height: 350px; /* Tinggi dikunci agar tidak kebesaran */
            display: flex;
            flex-direction: column;
        }
        .chart-container {
            position: relative;
            flex-grow: 1; /* Biar canvas ngikutin sisa ruang di card */
            min-height: 0;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h4 class="text-center mb-4">PERPUS <span class="text-info">DIGITAL</span></h4>
    <hr class="mx-3 text-secondary">
    <a href="<?= base_url('index.php/admin/dashboard'); ?>" class="active"><i class="fa fa-home me-2"></i> Dashboard</a>
    <a href="<?= base_url('index.php/admin/koleksi_buku'); ?>"><i class="fa fa-book me-2"></i> Koleksi Buku</a>
    <a href="<?= base_url('index.php/admin/data_anggota'); ?>"><i class="fa fa-users me-2"></i> Data Anggota</a>
    <a href="<?= base_url('index.php/admin/transaksi'); ?>"><i class="fa fa-exchange-alt me-2"></i> Peminjaman</a>
    <a href="<?= base_url('index.php/admin/laporan'); ?>"><i class="fa fa-file-alt me-2"></i> Laporan</a>
    <hr class="mx-3 text-secondary">
    <a href="<?= base_url('index.php/auth/logout'); ?>" class="text-danger"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <h6 class="m-0 text-secondary">Selamat Datang, <strong class="text-dark"><?= $this->session->userdata('nama'); ?></strong></h6>
        <span class="badge bg-primary px-3 py-2"><i class="fa fa-user-shield me-1"></i> Admin / Petugas</span>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card card-stats p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary shadow-sm me-3"><i class="fa fa-book"></i></div>
                    <div><h4 class="mb-0 fw-bold"><?= $total_buku; ?></h4><small class="text-muted">Total Buku</small></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success shadow-sm me-3"><i class="fa fa-users"></i></div>
                    <div><h4 class="mb-0 fw-bold"><?= $total_anggota; ?></h4><small class="text-muted">Anggota</small></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-warning shadow-sm me-3"><i class="fa fa-hand-holding"></i></div>
                    <div><h4 class="mb-0 fw-bold"><?= isset($total_pinjam) ? $total_pinjam : '0'; ?></h4><small class="text-muted">Dipinjam</small></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-danger shadow-sm me-3"><i class="fa fa-clock"></i></div>
                    <div><h4 class="mb-0 fw-bold">0</h4><small class="text-muted">Terlambat</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-8">
            <div class="card-chart">
                <h6 class="fw-bold mb-4 text-dark"><i class="fa fa-chart-bar me-2 text-primary"></i>Statistik Data Perpustakaan</h6>
                <div class="chart-container">
                    <canvas id="mainChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-chart">
                <h6 class="fw-bold mb-4 text-dark"><i class="fa fa-chart-pie me-2 text-success"></i>Perbandingan</h6>
                <div class="chart-container">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    window.onload = function() {
        // Chart Utama (Bar)
        const ctxMain = document.getElementById('mainChart').getContext('2d');
        new Chart(ctxMain, {
            type: 'bar',
            data: {
                labels: ['Total Buku', 'Total Anggota', 'Buku Dipinjam', 'Terlambat'],
                datasets: [{
                    label: 'Jumlah Data',
                    data: [<?= $total_buku; ?>, <?= $total_anggota; ?>, <?= $total_pinjam ?? 0; ?>, 0],
                    backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545'],
                    borderWidth: 0,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, // Menjaga agar grafik mengikuti tinggi container
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Pie Chart
        const ctxPie = document.getElementById('pieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ['Buku', 'Anggota'],
                datasets: [{
                    data: [<?= $total_buku; ?>, <?= $total_anggota; ?>],
                    backgroundColor: ['#0d6efd', '#198754']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    };
</script>

</body>
</html>