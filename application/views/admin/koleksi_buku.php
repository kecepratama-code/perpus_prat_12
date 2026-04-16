<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - Perpus Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background: #2c3e50; color: white; padding-top: 20px; z-index: 1000; }
        .sidebar h4 { font-weight: 700; margin-bottom: 25px; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 12px 25px; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; border-left: 5px solid #3498db; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .table thead { background-color: #f8f9fa; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center fw-bold">PERPUS <span class="text-info">DIGITAL</span></h4>
    <hr class="mx-3 text-secondary">
    <a href="<?= base_url('index.php/admin/dashboard'); ?>"><i class="fa fa-home me-2"></i> Dashboard</a>
    <a href="<?= base_url('index.php/admin/koleksi_buku'); ?>" class="active"><i class="fa fa-book me-2"></i> Koleksi Buku</a>
    
    <?php if(in_array($this->session->userdata('role'), ['admin', 'petugas'])): ?>
        <a href="<?= base_url('index.php/admin/data_anggota'); ?>"><i class="fa fa-users me-2"></i> Data Anggota</a>
        <a href="<?= base_url('index.php/admin/transaksi'); ?>"><i class="fa fa-exchange-alt me-2"></i> Peminjaman</a>
        <a href="<?= base_url('index.php/admin/laporan'); ?>"><i class="fa fa-file-alt me-2"></i> Laporan</a>
    <?php endif; ?>

    <hr class="mx-3 text-secondary">
    <a href="<?= base_url('index.php/auth/logout'); ?>" class="text-danger"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold m-0">Daftar Koleksi Buku</h3>
                <small class="text-muted">Kelola data buku perpustakaan Anda</small>
            </div>
            
            <?php if(in_array($this->session->userdata('role'), ['admin', 'petugas'])): ?>
                <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="fa fa-plus me-2"></i> Tambah Buku
                </button>
            <?php endif; ?>
        </div>

        <?= $this->session->flashdata('pesan'); ?>

        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Judul Buku</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th class="text-center" width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($buku as $b): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-bold"><?= $b['nama_buku']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $b['penerbit']; ?></span></td>
                            <td><?= isset($b['tahun_terbit']) ? $b['tahun_terbit'] : '-'; ?></td>
                            <td>
                                <span class="badge <?= ($b['stok'] > 0) ? 'bg-success' : 'bg-danger'; ?>">
                                    <?= $b['stok']; ?> unit
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if($this->session->userdata('role') == 'admin' || $this->session->userdata('role') == 'petugas') : ?>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $b['id_buku']; ?>">
                                            <i class="fa fa-edit"></i> Edit
                                        </button>
                                        <a href="<?= base_url('index.php/admin/hapus_buku/'.$b['id_buku']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus buku ini?')">
                                            <i class="fa fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal<?= $b['id_buku']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('index.php/admin/update_buku'); ?>" method="post">
                                        <div class="modal-header bg-warning text-white">
                                            <h5 class="modal-title"><i class="fa fa-edit me-2"></i>Edit Buku</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-start">
                                            <input type="hidden" name="id_buku" value="<?= $b['id_buku']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Judul Buku</label>
                                                <input type="text" name="nama_buku" class="form-control" value="<?= $b['nama_buku']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Penerbit</label>
                                                <input type="text" name="penerbit" class="form-control" value="<?= $b['penerbit']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Tahun Terbit</label>
                                                <input type="number" name="tahun_terbit" class="form-control" value="<?= isset($b['tahun_terbit']) ? $b['tahun_terbit'] : ''; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Stok</label>
                                                <input type="number" name="stok" class="form-control" value="<?= $b['stok']; ?>" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning text-white">Update Buku</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('index.php/admin/simpan_buku'); ?>" method="post">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fa fa-plus me-2"></i>Tambah Buku Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" name="nama_buku" class="form-control" placeholder="Masukkan judul buku" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="form-control" placeholder="Contoh: 2023" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" placeholder="Jumlah stok" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>