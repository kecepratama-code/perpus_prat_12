<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Peminjaman - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { background: #f5f7fa; min-height: 100vh; }
        .sidebar { height: 100vh; width: 260px; position: fixed; background: #2c3e50; color: white; z-index: 1000; }
        .sidebar-header { background: #16a085; padding: 25px; text-align: center; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 20px; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(22, 160, 133, 0.2); color: #16a085; border-left: 4px solid #16a085; }
        .main-content { margin-left: 260px; padding: 30px; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .badge-status { padding: 8px 12px; font-weight: 500; }
        .badge-status.kembali { background: #dff0d8; color: #2d6a4f; border: 1px solid #2d6a4f; }
        .badge-status.dipinjam { background: #fef9e7; color: #9a7d0a; border: 1px solid #9a7d0a; }
        .btn-aksi { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; color: white; text-decoration: none; transition: 0.2s; }
        .btn-kembali { background: #e67e22; }
        .btn-hapus { background: #e74c3c; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header"><h4>PERPUSTAKAAN</h4><p class="small mb-0">Admin Panel</p></div>
    <div class="sidebar-menu">
        <a href="<?= base_url('index.php/admin/dashboard'); ?>"><i class="fas fa-home me-2"></i> Dashboard</a>
        <a href="<?= base_url('index.php/admin/data_anggota'); ?>"><i class="fas fa-users me-2"></i> Data Anggota</a>
        <a href="<?= base_url('index.php/admin/koleksi_buku'); ?>"><i class="fas fa-book me-2"></i> Koleksi Buku</a>
        <a href="<?= base_url('index.php/admin/transaksi'); ?>" class="active"><i class="fas fa-exchange-alt me-2"></i> Transaksi</a>
        <hr class="mx-3 text-secondary">
        <a href="<?= base_url('index.php/auth/logout'); ?>" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
        <h5 class="m-0 fw-bold"><i class="fas fa-exchange-alt me-2 text-success"></i>DATA TRANSAKSI PEMINJAMAN</h5>
        <a href="<?= base_url('index.php/admin/laporan'); ?>" class="btn btn-outline-dark btn-sm">
            <i class="fas fa-print me-1"></i> Cetak Laporan
        </a>
    </div>

    <?= $this->session->flashdata('pesan'); ?>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($transaksi)): $no=1; foreach($transaksi as $item): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <span class="fw-bold d-block"><?= isset($item['nama_anggota']) ? $item['nama_anggota'] : 'Anggota'; ?></span>
                            <small class="text-muted">ID: #<?= isset($item['id_user']) ? $item['id_user'] : '-'; ?></small>
                        </td>
                        <td><?= isset($item['nama_buku']) ? $item['nama_buku'] : (isset($item['judul_buku']) ? $item['judul_buku'] : 'Buku'); ?></td>
                        <td>
                            <span class="small">
                                <i class="far fa-calendar-alt me-1"></i> 
                                <?= (isset($item['tgl_pinjam'])) ? date('d M Y', strtotime($item['tgl_pinjam'])) : '-'; ?>
                            </span>
                        </td>
                        <td>
                            <span class="small text-danger">
                                <i class="far fa-clock me-1"></i> 
                                <?php 
                                    if(isset($item['batas_kembali'])) {
                                        echo date('d M Y', strtotime($item['batas_kembali']));
                                    } elseif(isset($item['tgl_kembali'])) {
                                        echo date('d M Y', strtotime($item['tgl_kembali']));
                                    } else {
                                        echo "-";
                                    }
                                ?>
                            </span>
                        </td>
                        <td>
                            <?php $status = isset($item['status']) ? $item['status'] : 'dipinjam'; ?>
                            <span class="badge rounded-pill <?= ($status == 'dikembalikan' || $status == 'kembali') ? 'badge-status kembali' : 'badge-status dipinjam'; ?>">
                                <i class="fas <?= ($status == 'dikembalikan' || $status == 'kembali') ? 'fa-check-circle' : 'fa-hourglass-half'; ?> me-1"></i>
                                <?= ucfirst($status); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-2 justify-content-center">
                                <?php if(isset($item['status']) && $item['status'] != 'dikembalikan'): ?>
                                    <a href="<?= base_url('index.php/admin/kembalikan/'.$item['id_pinjam']); ?>" 
                                       class="btn-aksi btn-kembali" 
                                       title="Kembalikan"
                                       onclick="return confirm('Apakah buku sudah dikembalikan?')">
                                        <i class="fas fa-undo"></i>
                                    </a>
                                <?php endif; ?>

                                <a href="<?= base_url('index.php/admin/hapus_transaksi/'.(isset($item['id_pinjam']) ? $item['id_pinjam'] : '')); ?>" 
                                   class="btn-aksi btn-hapus" 
                                   title="Hapus" 
                                   onclick="return confirm('Hapus riwayat?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">Belum ada transaksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>$