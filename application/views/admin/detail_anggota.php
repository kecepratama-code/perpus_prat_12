<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Anggota - Perpustakaan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; }
        .sidebar { height: 100vh; width: 260px; position: fixed; background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%); color: white; padding-top: 0; z-index: 1000; box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1); }
        .sidebar-header { background: linear-gradient(135deg, #16a085 0%, #138d75 100%); padding: 25px; text-align: center; border-bottom: 3px solid rgba(255, 255, 255, 0.1); }
        .sidebar-header-icon { font-size: 36px; margin-bottom: 10px; }
        .sidebar-header h4 { font-size: 16px; font-weight: 700; margin: 0; letter-spacing: 0.5px; }
        .sidebar-header p { font-size: 11px; margin: 5px 0 0 0; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px; }
        .sidebar-menu { padding: 20px 0; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; transition: all 0.3s ease; border-left: 4px solid transparent; font-size: 14px; font-weight: 500; }
        .sidebar a:hover { background: rgba(255, 255, 255, 0.05); color: white; border-left-color: #16a085; padding-left: 25px; }
        .sidebar a.active { background: rgba(22, 160, 133, 0.2); color: #16a085; border-left-color: #16a085; padding-left: 25px; font-weight: 700; }
        .sidebar-logout { position: absolute; bottom: 20px; width: 100%; padding: 0 20px; }
        .sidebar-logout a { background: rgba(231, 76, 60, 0.1); color: #e74c3c; border-radius: 8px; padding: 12px 20px; text-align: center; font-weight: 600; border-left: none; text-decoration: none; display: block; }
        .sidebar-logout a:hover { background: rgba(231, 76, 60, 0.2); border-left: none; }
        .main-content { margin-left: 260px; padding: 30px 25px; }
        .page-header { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
        .page-header h5 { color: #2c3e50; font-weight: 700; margin: 0; }
        .btn-back { background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.3s ease; }
        .btn-back:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2); color: white; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); overflow: hidden; }
        .detail-container { display: grid; grid-template-columns: 1fr 2fr; gap: 25px; }
        .profile-card { background: white; padding: 30px; border-radius: 15px; text-align: center; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); }
        .profile-icon { font-size: 64px; color: #16a085; margin-bottom: 15px; }
        .profile-name { font-size: 20px; font-weight: 700; color: #2c3e50; margin-bottom: 5px; }
        .profile-role { font-size: 12px; color: #7f8c8d; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .info-item { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); }
        .info-label { font-size: 11px; color: #7f8c8d; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 8px; display: block; }
        .info-value { font-size: 14px; color: #2c3e50; font-weight: 700; }
        .info-item.full { grid-column: 1 / -1; }
        .badge-nis { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; }
        @media (max-width: 768px) { .sidebar { width: 0; } .main-content { margin-left: 0; padding: 15px; } .detail-container { grid-template-columns: 1fr; } .page-header { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-header-icon"><i class="fas fa-book-reader"></i></div>
        <h4>PERPUSTAKAAN</h4>
        <p>Admin</p>
    </div>
    <div class="sidebar-menu">
        <a href="<?= base_url('index.php/admin/dashboard'); ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="<?= base_url('index.php/admin/data_anggota'); ?>" class="active"><i class="fas fa-users me-2"></i> Data Anggota</a>
        <a href="<?= base_url('index.php/admin/koleksi_buku'); ?>"><i class="fas fa-book me-2"></i> Koleksi Buku</a>
        <a href="<?= base_url('index.php/admin/transaksi'); ?>"><i class="fas fa-exchange-alt me-2"></i> Transaksi</a>
        <a href="<?= base_url('index.php/admin/laporan'); ?>"><i class="fas fa-scroll me-2"></i> Laporan</a>
    </div>
    <div class="sidebar-logout">
        <a href="<?= base_url('index.php/auth/logout'); ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="page-header">
        <h5><i class="fas fa-user-circle me-2" style="color: #16a085;"></i>Detail Anggota</h5>
        <a href="<?= base_url('index.php/admin/data_anggota'); ?>" class="btn-back">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="detail-container">
        <div class="profile-card">
            <div class="profile-icon"><i class="fas fa-user-circle"></i></div>
            <div class="profile-name"><?= $anggota['nama_user']; ?></div>
            <div class="profile-role"><?= ucfirst($anggota['role']); ?></div>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <span class="info-label"><i class="fas fa-at me-1"></i>Username</span>
                <div class="info-value"><?= $anggota['username']; ?></div>
            </div>

            <div class="info-item">
                <span class="info-label"><i class="fas fa-id-card me-1"></i>NIS</span>
                <div class="info-value"><span class="badge-nis"><?= $anggota['nis']; ?></span></div>
            </div>

            <div class="info-item">
                <span class="info-label"><i class="fas fa-graduation-cap me-1"></i>Kelas</span>
                <div class="info-value"><?= $anggota['kelas']; ?></div>
            </div>

            <div class="info-item">
                <span class="info-label"><i class="fas fa-book me-1"></i>Jurusan</span>
                <div class="info-value"><?= $anggota['jurusan']; ?></div>
            </div>

            <div class="info-item full">
                <span class="info-label"><i class="fas fa-phone me-1"></i>Nomor Telepon</span>
                <div class="info-value"><?= $anggota['no_telp'] ?: '-'; ?></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
