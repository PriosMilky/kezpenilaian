<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Akun</title>

    <link href="<?php echo base_url()?>assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1cc88a, #4e73df);
            font-family: 'Poppins', sans-serif;
        }

        .register-container {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px 30px;
            width: 100%;
            max-width: 420px;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-15px);}
            to {opacity: 1; transform: translateY(0);}
        }

        .register-container h3 {
            text-align: center;
            color: #4e73df;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .register-container p {
            text-align: center;
            color: #6c757d;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px 12px;
        }

        .btn-success {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            background-color: #1cc88a;
            border: none;
            transition: background 0.3s ease;
            font-weight: 500;
        }

        .btn-success:hover {
            background-color: #17a673;
        }

        .form-text {
            text-align: center;
            margin-top: 15px;
        }

        .form-text a {
            color: #4e73df;
            text-decoration: none;
        }
 
        .form-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <h3>Buat Akun Baru</h3>
        <p>Daftar untuk mulai menggunakan sistem</p>

       <?php echo form_open('auth/proses_register'); ?>
    <div class="form-group mb-3">
        <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
    </div>
    <div class="form-group mb-3">
        <input type="text" class="form-control" name="username" placeholder="Username" required>
    </div>
    <div class="form-group mb-3">
        <input type="password" class="form-control" name="password" placeholder="Password" required>
    </div>
    <button type="submit" name="submit" class="btn btn-success">Daftar</button>
<?php echo form_close(); ?>


        <div class="form-text">
            Sudah punya akun? <a href="<?php echo site_url('auth'); ?>">Login di sini</a>
        </div>
    </div>

    <script src="<?php echo base_url()?>assets/js/jquery-1.11.1.min.js"></script>
    <script src="<?php echo base_url()?>assets/js/bootstrap.min.js"></script>
</body>
</html>
