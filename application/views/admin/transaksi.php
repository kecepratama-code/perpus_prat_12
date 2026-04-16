<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background: #2c3e50; color: white; padding-top: 20px; z-index: 1000; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 15px 25px; display: block; transition: 0.3s; }
        .sidebar a:hover { background: #34495e; color: white; border-left: 5px solid #3498db; }
        .sidebar a.active { background: #3498db; color: white; border-left: 5px solid #2980b9; }
        .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .btn-info { background-color: #3498db; color: white; }
    </style>
</head>
<body>

<?php $this->load->view('admin/layout/sidebar'); ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
        <h5 class="m-0 fw-bold text-secondary"><i class="fa fa-exchange-alt text-primary me-2"></i> DATA PEMINJAMAN BUKU</h5>
        <span class="badge bg-primary px-3 py-2">Total Transaksi: <?= count($transaksi); ?></span>
    </div>

    <?= $this->session->flashdata('pesan'); ?>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted text-uppercase small">
                        <th class="py-3">No</th>
                        <th class="py-3">Peminjam</th>
                        <th class="py-3">Judul Buku</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($transaksi)): ?>
                        <?php $no = 1; foreach($transaksi as $t) : ?>
                        <tr>
                            <td class="fw-bold"><?= $no++; ?></td>
                            <td class="fw-semibold"><?= $t['nama_anggota']; ?></td>
                            <td><?= $t['nama_buku']; ?></td>
                            <td>
                                <?php if($t['status'] == 'dipinjam'): ?>
                                    <span class="badge bg-warning text-dark"><i class="fa fa-clock me-1"></i> Dipinjam</span>
                                <?php else: ?>
                                    <span class="badge bg-success"><i class="fa fa-check me-1"></i> Kembali</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-info btn-sm text-white" data-bs-toggle="modal" data-bs-target="#detailPinjam<?= $t['id_peminjaman']; ?>">
                                        <i class="fa fa-eye"></i>
                                    </button>

                                    <?php if($t['status'] == 'dipinjam'): ?>
                                        <a href="<?= base_url('index.php/admin/kembalikan/'.$t['id_peminjaman']); ?>" 
                                           class="btn btn-primary btn-sm" 
                                           onclick="return confirm('Buku sudah dikembalikan?')">
                                            <i class="fa fa-undo"></i>
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?= base_url('index.php/admin/hapus_transaksi/'.$t['id_peminjaman']); ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus riwayat transaksi ini?')">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="detailPinjam<?= $t['id_peminjaman']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title fw-bold"><i class="fa fa-info-circle me-2"></i> Rincian Peminjaman</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4 text-center">
                                        <div class="bg-light rounded-circle d-inline-block p-3 mb-3">
                                            <i class="fa fa-book-reader fa-3x text-primary"></i>
                                        </div>
                                        <h4 class="fw-bold mb-1"><?= $t['nama_anggota']; ?></h4>
                                        <p class="text-muted mb-3">Status: <?= ($t['status'] == 'dipinjam') ? 'Masih Meminjam' : 'Sudah Dikembalikan'; ?></p>
                                        <hr>
                                        <div class="row text-start">
                                            <div class="col-12 mb-2">
                                                <strong>Judul Buku:</strong><br>
                                                <span class="text-primary fw-bold"><?= $t['nama_buku']; ?></span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Penerbit:</strong><br><?= $t['penerbit']; ?>
                                            </div>
                                            <div class="col-6">
                                                <strong>Tahun:</strong><br><?= $t['tahun_terbit']; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary w-100" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data transaksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>