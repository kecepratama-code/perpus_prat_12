<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Digital</title>

    <!-- Bootstrap & Font -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            background: #f4f6f9;
        }

        /* Sidebar kiri (samakan dashboard) */
        .sidebar {
            width: 260px;
            background: #2f3e4e;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 20px;
        }

        /* Content kanan */
        .content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Box login */
        .login-box {
            width: 100%;
            max-width: 380px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .login-box h3 {
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
            color: #2f3e4e;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .form-control {
            border-radius: 6px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: #2f3e4e;
            box-shadow: none;
        }

        .btn-login {
            width: 100%;
            background: #2f3e4e;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #1f2a36;
        }

        .alert-error {
            background: #fdecea;
            color: #c0392b;
            padding: 10px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .login-footer {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
        }

        .login-footer a {
            color: #2f3e4e;
            font-weight: 600;
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        PERPUS DIGITAL
    </div>

    <!-- Content -->
    <div class="content">
        <div class="login-box">
            <h3><i class="fas fa-sign-in-alt me-2"></i>Login</h3>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('index.php/auth/proses_login'); ?>">
                
                <div class="form-group">
                    <label><i class="fas fa-user me-1"></i> Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock me-1"></i> Password</label>
                    <input type="password" name="pwd" class="form-control" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn-login">
                    Login
                </button>
            </form>

            <div class="login-footer">
                Belum punya akun?
                <a href="<?= base_url('index.php/auth/registrasi'); ?>">Daftar di sini</a>
            </div>
        </div>
    </div>

</body>
</html>