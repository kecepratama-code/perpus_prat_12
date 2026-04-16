<div class="sidebar">
    <h4 class="text-center fw-bold mb-4">PERPUS <span class="text-info">DIGITAL</span></h4>
    <hr class="mx-3">
    <a href="<?= base_url('index.php/admin/dashboard'); ?>" class="<?= ($this->uri->segment(2) == 'dashboard') ? 'active' : ''; ?>"><i class="fa fa-home me-2"></i> Dashboard</a>
    <a href="<?= base_url('index.php/admin/koleksi_buku'); ?>" class="<?= ($this->uri->segment(2) == 'koleksi_buku') ? 'active' : ''; ?>"><i class="fa fa-book me-2"></i> Koleksi Buku</a>
    <a href="<?= base_url('index.php/admin/data_anggota'); ?>" class="<?= ($this->uri->segment(2) == 'data_anggota') ? 'active' : ''; ?>"><i class="fa fa-users me-2"></i> Data Anggota</a>
    <a href="<?= base_url('index.php/admin/transaksi'); ?>" class="<?= ($this->uri->segment(2) == 'transaksi') ? 'active' : ''; ?>"><i class="fa fa-exchange-alt me-2"></i> Peminjaman</a>
    <a href="<?= base_url('index.php/admin/laporan'); ?>" class="<?= ($this->uri->segment(2) == 'laporan') ? 'active' : ''; ?>"><i class="fa fa-file-alt me-2"></i> Laporan</a>
    <hr class="mx-3 text-secondary">
    <a href="<?= base_url('index.php/auth/logout'); ?>" class="text-danger"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
</div>