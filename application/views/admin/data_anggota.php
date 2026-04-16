<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Perpustakaan Digital</title>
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
        .btn-detail { background-color: #3498db; color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center fw-bold mb-4">PERPUS <span class="text-info">DIGITAL</span></h4>
    <hr class="mx-3">
    <a href="<?= base_url('index.php/admin/dashboard'); ?>"><i class="fa fa-home me-2"></i> Dashboard</a>
    <a href="<?= base_url('index.php/admin/koleksi_buku'); ?>"><i class="fa fa-book me-2"></i> Koleksi Buku</a>
    <a href="<?= base_url('index.php/admin/data_anggota'); ?>" class="active"><i class="fa fa-users me-2"></i> Data Anggota</a>
    <a href="<?= base_url('index.php/admin/transaksi'); ?>"><i class="fa fa-exchange-alt me-2"></i> Peminjaman</a>
    <a href="<?= base_url('index.php/admin/laporan'); ?>"><i class="fa fa-file-alt me-2"></i> Laporan</a>
    <hr class="mx-3 text-secondary">
    <a href="<?= base_url('index.php/auth/logout'); ?>" class="text-danger"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
        <h5 class="m-0 fw-bold text-secondary"><i class="fa fa-users text-primary me-2"></i> DATA ANGGOTA PERPUSTAKAAN</h5>
        <span class="badge bg-primary px-3 py-2">Total: <?= count($anggota); ?> Orang</span>
    </div>

    <?= $this->session->flashdata('pesan'); ?>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-muted text-uppercase small">
                        <th class="py-3">No</th>
                        <th class="py-3">NIS</th>
                        <th class="py-3">Nama Anggota</th>
                        <th class="py-3">Kelas / Jurusan</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($anggota)): ?>
                        <?php $no = 1; foreach($anggota as $a) : ?>
                        <tr>
                            <td class="fw-bold"><?= $no++; ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $a['nis']; ?></span></td>
                            <td><span class="fw-semibold"><?= $a['nama']; ?></span></td>
                            <td><?= $a['kelas']; ?> - <?= $a['jurusan']; ?></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-detail btn-sm" data-bs-toggle="modal" data-bs-target="#detailUser<?= $a['id']; ?>"><i class="fa fa-eye"></i></button>
                                    <button class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#editUser<?= $a['id']; ?>"><i class="fa fa-edit"></i></button>
                                    <a href="<?= base_url('index.php/admin/hapus_anggota/'.$a['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')"><i class="fa fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="detailUser<?= $a['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header border-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <div id="printArea<?= $a['id']; ?>" class="text-center">
                                            <div style="background:#0d6efd; color:white; border-radius:50%; width:80px; height:80px; line-height:80px; margin:0 auto 15px; font-size:30px;">
                                                <i class="fa fa-user"></i>
                                            </div>
                                            <h4 class="fw-bold"><?= $a['nama']; ?></h4>
                                            <p>NIS: <?= $a['nis']; ?></p>
                                            <hr>
                                            <div class="row text-start px-3">
                                                <div class="col-6"><strong>Kelas:</strong><br><?= $a['kelas']; ?></div>
                                                <div class="col-6"><strong>Jurusan:</strong><br><?= $a['jurusan']; ?></div>
                                                <div class="col-12 mt-2"><strong>No. Telp:</strong><br><?= $a['no_telp']; ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-primary w-100" onclick="printIDCard('printArea<?= $a['id']; ?>')">
                                            <i class="fa fa-print"></i> Cetak ID Card
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function printIDCard(divName) {
    var printContents = document.getElementById(divName).innerHTML;
    var printWindow = window.open('', '', 'height=500,width=800');
    
    printWindow.document.write('<html><head><title>ID Card</title>');
    printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');
    printWindow.document.write('<style>body{text-align:center; padding:50px;} .fa-user{display:none;}</style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(printContents);
    printWindow.document.write('</body></html>');
    
    printWindow.document.close();
    setTimeout(function() {
        printWindow.focus();
        printWindow.print();
        printWindow.close();
    }, 500);
}
</script>

</body>
</html>