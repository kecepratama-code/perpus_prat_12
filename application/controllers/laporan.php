<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background: #2c3e50; color: white; padding-top: 20px; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 25px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 5px solid #3498db; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center fw-bold mb-4">PERPUS <span class="text-info">DIGITAL</span></h4>
    <a href="<?= base_url('index.php/admin/dashboard'); ?>"><i class="fa fa-home me-2"></i> Dashboard</a>
    <a href="<?= base_url('index.php/admin/koleksi_buku'); ?>"><i class="fa fa-book me-2"></i> Koleksi Buku</a>
    <a href="<?= base_url('index.php/admin/data_anggota'); ?>"><i class="fa fa-users me-2"></i> Data Anggota</a>
    <a href="<?= base_url('index.php/admin/laporan'); ?>" class="active"><i class="fa fa-file-alt me-2"></i> Laporan</a>
    <a href="<?= base_url('index.php/auth/logout'); ?>" class="text-danger mt-5"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold"><i class="fa fa-file-invoice text-primary me-2"></i> Laporan Transaksi Peminjaman</h5>
        <button class="btn btn-success" onclick="window.print()"><i class="fa fa-print me-2"></i> Cetak Laporan</button>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr style="font-size: 13px;">
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Status Denda</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($laporan)): ?>
                        <?php $no=1; foreach($laporan as $l): ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="fw-bold"><?= $l['nama_peminjam']; ?></td>
                            <td><?= date('d/m/Y', strtotime($l['tgl_pinjam'])); ?></td>
                            <td><?= date('d/m/Y', strtotime($l['batas_kembali'])); ?></td>
                            <td><?= ($l['tgl_pengembalian'] != '0000-00-00') ? date('d/m/Y', strtotime($l['tgl_pengembalian'])) : '-'; ?></td>
                            <td class="text-center">
                                <?php if($l['status'] == 'Kembali'): ?>
                                    <span class="badge bg-success">Sudah Dikembalikan</span>
                                <?php elseif($l['status'] == 'Dipinjam'): ?>
                                    <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Terlambat</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-danger fw-bold">Rp <?= number_format($l['denda'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <?= ($l['denda'] > 0 && $l['status_denda'] == 'Belum') ? '<span class="text-danger fw-bold">BELUM LUNAS</span>' : '<span class="text-success text-muted">LUNAS</span>'; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data transaksi peminjaman.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>