<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Perpustakaan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; }
        body { background: linear-gradient(135deg, #16a085 0%, #138d75 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .register-container { background: white; border-radius: 20px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2); overflow: hidden; width: 100%; max-width: 450px; }
        .register-header { background: linear-gradient(135deg, #16a085 0%, #138d75 100%); padding: 40px 30px 30px; text-align: center; color: white; }
        .register-header-icon { font-size: 48px; margin-bottom: 15px; }
        .register-header h2 { font-size: 28px; font-weight: 700; margin-bottom: 5px; }
        .register-header p { font-size: 13px; opacity: 0.9; }
        .register-form { padding: 40px 30px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: #2c3e50; font-weight: 600; font-size: 13px; margin-bottom: 8px; }
        .form-group input { width: 100%; padding: 12px 15px; border: 2px solid #e0e6f0; border-radius: 8px; font-size: 13px; font-family: 'Poppins'; transition: all 0.3s ease; }
        .form-group input:focus { outline: none; border-color: #16a085; box-shadow: 0 0 0 3px rgba(22, 160, 133, 0.1); }
        .form-group input::placeholder { color: #bdc3c7; }
        .btn-register { background: linear-gradient(135deg, #16a085 0%, #138d75 100%); color: white; width: 100%; padding: 12px; border: none; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; transition: all 0.3s ease; }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(22, 160, 133, 0.3); }
        .alert-error { background: #fadbd8; border: 1px solid #f5b7b1; color: #c0392b; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
        .register-footer { text-align: center; padding: 0 30px 30px; color: #7f8c8d; font-size: 13px; }
        .register-footer a { color: #16a085; text-decoration: none; font-weight: 600; }
        .register-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-header">
        <div class="register-header-icon"><i class="fas fa-user-plus"></i></div>
        <h2>Daftar Member</h2>
        <p>Sistem Manajemen Perpustakaan Digital</p>
    </div>
    
    <div class="register-form">
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('sukses')): ?>
            <div style="background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 13px;">
                <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('sukses'); ?>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('pesan')): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('pesan'); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="<?= base_url('index.php/auth/proses_registrasi'); ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label><i class="fas fa-user me-2" style="color: #16a085;"></i>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-id-card me-2" style="color: #16a085;"></i>NIS</label>
                <input type="text" name="nis" placeholder="Masukkan NIS" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-graduation-cap me-2" style="color: #16a085;"></i>Kelas</label>
                <input type="text" name="kelas" placeholder="Contoh: X TKJ" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-book me-2" style="color: #16a085;"></i>Jurusan</label>
                <input type="text" name="jurusan" placeholder="Masukkan jurusan" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-phone me-2" style="color: #16a085;"></i>No Telp</label>
                <input type="text" name="no_telp" placeholder="Masukkan nomor telepon" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-at me-2" style="color: #16a085;"></i>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock me-2" style="color: #16a085;"></i>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" class="btn-register">
                <i class="fas fa-user-check me-2"></i>Daftar
            </button>
        </form>
    </div>
    
    <div class="register-footer">
        Sudah punya akun? <a href="<?= base_url('index.php/auth'); ?>">Login di sini</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
