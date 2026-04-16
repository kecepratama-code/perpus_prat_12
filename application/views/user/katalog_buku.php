<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Perpustakaan Sekolah</title>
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
        .sidebar-logout a { background: rgba(231, 76, 60, 0.1); color: #e74c3c; border-radius: 8px; padding: 12px 20px; text-align: center; font-weight: 600; border-left: none; }
        .sidebar-logout a:hover { background: rgba(231, 76, 60, 0.2); border-left: none; }
        .main-content { margin-left: 260px; padding: 30px 25px; }
        .page-header { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .page-header h5 { color: #2c3e50; font-weight: 700; margin: 0; }
        .search-box { padding: 10px 15px; border: 1px solid #e0e6f0; border-radius: 8px; width: 250px; font-size: 13px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); overflow: hidden; }
        .table { margin-bottom: 0; }
        .table thead { background: linear-gradient(135deg, #f5f7fa 0%, #e8eff5 100%); border-bottom: 2px solid #e0e6f0; }
        .table thead th { color: #2c3e50; font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; padding: 15px 12px; border: none; }
        .table tbody tr { transition: all 0.3s ease; border-bottom: 1px solid #f0f0f0; }
        .table tbody tr:hover { background: rgba(22, 160, 133, 0.03); }
        .table tbody td { padding: 15px 12px; color: #2c3e50; font-size: 13px; }
        .badge-stock { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-stock.available { background: linear-gradient(135deg, #27ae60 0%, #229954 100%); color: white; }
        .badge-stock.unavailable { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white; }
        .btn-borrow { background: linear-gradient(135deg, #16a085 0%, #138d75 100%); color: white; padding: 8px 15px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: all 0.3s ease; }
        .btn-borrow:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(22, 160, 133, 0.3); color: white; }
        .btn-borrow:disabled { background: #bdc3c7; cursor: not-allowed; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 0; }
        .alert-warning { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; }
        .alert-success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .alert-danger { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        .alert-dismissible .btn-close { filter: invert(0); opacity: 0.7; }
        .empty-state { text-align: center; padding: 60px 20px; color: #7f8c8d; }
        .empty-state i { font-size: 48px; color: #bdc3c7; margin-bottom: 15px; }
        @media (max-width: 768px) { .sidebar { width: 0; } .main-content { margin-left: 0; padding: 15px; } .page-header { flex-direction: column; gap: 15px; align-items: flex-start; } }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-header-icon"><i class="fas fa-book-reader"></i></div>
        <h4>PERPUSTAKAAN</h4>
        <p>Member</p>
    </div>
    <div class="sidebar-menu">
        <a href="<?= base_url('index.php/peminjam/dashboard'); ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="<?= base_url('index.php/peminjam/katalog'); ?>" class="active"><i class="fas fa-book me-2"></i> Katalog Buku</a>
        <a href="<?= base_url('index.php/peminjam/riwayat'); ?>"><i class="fas fa-history me-2"></i> Riwayat Pinjam</a>
        <a href="<?= base_url('index.php/peminjam/koleksi'); ?>"><i class="fas fa-bookmark me-2"></i> Koleksi Saya</a>
    </div>
    <div class="sidebar-logout">
        <a href="<?= base_url('index.php/auth/logout'); ?>"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="page-header">
        <h5><i class="fas fa-book me-2" style="color: #16a085;"></i>Katalog Buku</h5>
        <span class="user-badge" style="background: linear-gradient(135deg, #16a085 0%, #138d75 100%); color: white; padding: 10px 20px; border-radius: 20px; font-size: 13px; font-weight: 600;"><i class="fas fa-user-circle me-1"></i><?= $this->session->userdata('nama'); ?></span>
    </div>

    <?php if($this->session->flashdata('pesan')): ?>
        <div style="margin-bottom: 25px;">
            <?php echo $this->session->flashdata('pesan'); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($buku)): ?>
                        <?php $no = 1; foreach($buku as $item): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-bold"><?= $item['nama_buku']; ?></td>
                            <td><?= $item['penerbit']; ?></td>
                            <td><?= $item['tahun_terbit']; ?></td>
                            <td>
                                <span class="badge-stock <?= ($item['stok'] > 0) ? 'available' : 'unavailable'; ?>">
                                    <?= $item['stok'] > 0 ? 'Tersedia (' . $item['stok'] . ')' : 'Habis'; ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                    $bisa_pinjam = ($item['stok'] > 0) && (!in_array($item['id_buku'], $active_borrows));
                                    $is_borrowed = in_array($item['id_buku'], $active_borrows);
                                    $is_empty = $item['stok'] == 0;
                                ?>
                                <?php if($bisa_pinjam): ?>
                                    <a href="<?= base_url('index.php/peminjaman/tambah_pinjam/'.$item['id_buku']); ?>" class="btn-borrow">
                                        <i class="fas fa-plus me-1"></i>Pinjam
                                    </a>
                                <?php elseif($is_borrowed): ?>
                                    <button class="btn-borrow" style="background: #bdc3c7; cursor: not-allowed;" disabled title="Anda sudah meminjam buku ini">
                                        <i class="fas fa-bookmark me-1"></i>Sedang Dipinjam
                                    </button>
                                <?php elseif($is_empty): ?>
                                    <button class="btn-borrow" style="background: #bdc3c7; cursor: not-allowed;" disabled title="Stok habis">
                                        <i class="fas fa-ban me-1"></i>Stok Habis
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Belum ada buku di katalog</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
