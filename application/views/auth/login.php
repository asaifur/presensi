<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Presensi</title>

    <link rel="stylesheet" href="<?php echo base_url('assets/AdminLTE/plugins/fontawesome-free/css/all.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/AdminLTE/plugins/icheck-bootstrap/icheck-bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/AdminLTE/dist/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600;700&display=swap">
    <style>
        body {
            font-family: 'Source Sans Pro', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 45%, #334155 100%);
        }

        .login-page {
            min-height: 100vh;
        }

        .login-box {
            width: 420px;
        }

        .login-card-body {
            border-radius: 18px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
        }

        .brand-text {
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .login-logo a {
            color: #fff;
            text-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        }

        .login-box-msg {
            font-size: 1rem;
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="#"><span class="brand-text">Presensi</span> Auth</a>
        </div>

        <div class="card">
            <div class="card-body login-card-body">
                <div class="text-center mb-3">
                    <h1 class="h4 mb-1">Form Login</h1>
                    <p class="text-muted mb-0">Masuk menggunakan username atau email dan password.</p>
                </div>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $this->session->flashdata('error'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $this->session->flashdata('success'); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php echo validation_errors('<div class="alert alert-warning mb-3">', '</div>'); ?>

                <?php echo form_open('login', array('autocomplete' => 'off')); ?>
                <div class="form-group mb-3">
                    <label for="username" class="small text-muted mb-1">Username / Email</label>
                    <div class="input-group">
                        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username atau email" value="<?php echo set_value('username'); ?>" autofocus>
                        <div class="input-group-append">
                            <div class="input-group-text"><span class="fas fa-user"></span></div>
                        </div>
                    </div>
                </div>
                <div class="form-group mb-3">
                    <label for="password" class="small text-muted mb-1">Password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password">
                        <div class="input-group-append">
                            <div class="input-group-text"><span class="fas fa-lock"></span></div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember">
                            <label for="remember">Ingat saya</label>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                    </div>
                </div>
                <?php echo form_close(); ?>

                <p class="mb-0 mt-3 text-center text-muted small">
                    Jika akun belum ada, tambahkan user pada tabel <strong>users</strong>.
                </p>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url('assets/AdminLTE/plugins/jquery/jquery.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/AdminLTE/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/AdminLTE/dist/js/adminlte.min.js'); ?>"></script>
</body>

</html>