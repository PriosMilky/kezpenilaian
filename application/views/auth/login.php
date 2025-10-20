<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Sistem Pemilihan Guru Terbaik</title>

    <link href="<?php echo base_url()?>assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-15px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .login-container h3 {
            text-align: center;
            color: #4e73df;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px 12px;
        }

        .btn-primary {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            background-color: #4e73df;
            border: none;
            transition: background 0.3s ease;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
        }

        .form-text {
            text-align: center;
            margin-top: 15px;
        }

        .form-text a {
            color: #1cc88a;
            text-decoration: none;
        }

        .form-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h3>Selamat Datang 👋</h3>
        <p class="text-center text-muted mb-4">Silakan login untuk melanjutkan</p>

        <?php echo form_open('Auth/chek_login'); ?>
            <div class="form-group mb-3">
                <input class="form-control" placeholder="E-mail" name="username" type="text" autofocus required>
            </div>
            <div class="form-group mb-3">
                <input class="form-control" placeholder="Password" name="password" type="password" required>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <label class="form-check-label text-muted">
                    <input name="remember" type="checkbox" value="Remember Me"> Ingat Saya
                </label>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Login</button>
        <?php echo form_close(); ?>

        <div class="form-text">
            Belum punya akun? <a href="<?php echo site_url('auth/register'); ?>">Daftar di sini</a>
        </div>
    </div>

    <script src="<?php echo base_url()?>assets/js/jquery-1.11.1.min.js"></script>
    <script src="<?php echo base_url()?>assets/js/bootstrap.min.js"></script>
</body>
</html>
