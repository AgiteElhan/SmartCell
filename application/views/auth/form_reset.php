<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SmartCell - Forgot Password</title>

    <!-- Custom fonts for this template-->
    <link href="<?php echo base_url()?>/assets/sb-admin2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?php echo base_url()?>/assets/sb-admin2/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-block bg-password-image">
                                <div class="d-flex align-items-center justify-content-center h-100 p-4">
                                    <div class="text-center">
                                        <img src="<?php echo base_url('public/image/logo-remove.png'); ?>" 
                                            alt="SmartCell Logo" 
                                            class="img-fluid mb-4" 
                                            style="max-width: 300px;">
                                        <h4 class="text-gray-800 mb-2">Lupa Password?</h4>
                                        <p class="text-gray-600">Jangan khawatir, kami akan membantu Anda mengatur ulang password dengan mudah.</p>
                                        <div class="mt-4">
                                            <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                                            <p class="text-sm text-gray-600">Keamanan akun Anda adalah prioritas kami</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center mb-4">
                                        <div class="mb-3">
                                            <i class="fas fa-key fa-3x text-primary"></i>
                                        </div>
                                        <h1 class="h4 text-gray-900 mb-2 font-weight-bold">Reset Password</h1>
                                        <p class="text-muted mb-4">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Silahkan masukkan email dan password baru Anda
                                        </p>
                                    </div>

                                    <?php if($this->session->flashdata('message')): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle mr-2"></i>
                                            <?php echo $this->session->flashdata('message'); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <?php if($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle mr-2"></i>
                                            <?php echo $this->session->flashdata('error'); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <form class="user" method="post" action="<?php echo base_url('auth/reset_password'); ?>">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-right-0">
                                                        <i class="fas fa-envelope text-primary"></i>
                                                    </span>
                                                </div>
                                                <input type="text" 
                                                       name="username" 
                                                       class="form-control form-control-user border-left-0 pl-0" 
                                                       placeholder="Masukkan Username..." 
                                                       value="<?php echo set_value('username'); ?>"
                                                       required>
                                            </div>
                                            <?php echo form_error('username', '<small class="text-danger ml-3"><i class="fas fa-exclamation-circle"></i> ', '</small>'); ?>
                                        </div>

                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-right-0">
                                                        <i class="fas fa-lock text-primary"></i>
                                                    </span>
                                                </div>
                                                <input type="password" 
                                                       name="password" 
                                                       class="form-control form-control-user border-left-0 pl-0" 
                                                       placeholder="Masukkan Password Baru"
                                                       required
                                                       minlength="6">
                                            </div>
                                            <?php echo form_error('password', '<small class="text-danger ml-3"><i class="fas fa-exclamation-circle"></i> ', '</small>'); ?>
                                            <small class="form-text text-muted ml-3">
                                                <i class="fas fa-info-circle"></i> Minimal 6 karakter
                                            </small>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-user btn-block shadow-sm">
                                            <i class="fas fa-sync-alt mr-2"></i>
                                            Reset Password
                                        </button>
                                    </form>

                                    <hr class="my-4">

                                    <div class="text-center">
                                        <a class="small text-decoration-none" href="<?php echo site_url('auth/login'); ?>">
                                            <i class="fas fa-arrow-left mr-1"></i>
                                            Kembali ke Login
                                        </a>
                                    </div>

                                    <div class="text-center mt-3">
                                        <a class="small text-decoration-none" href="<?php echo site_url('auth/register'); ?>">
                                            <i class="fas fa-user-plus mr-1"></i>
                                            Belum Punya Akun? Daftar di sini!
                                        </a>
                                    </div>

                                    <div class="text-center mt-4 pt-3 border-top">
                                        <small class="text-muted">
                                            <i class="fas fa-question-circle mr-1"></i>
                                            Butuh bantuan? Hubungi 
                                            <a href="mailto:support@smartcell.com" class="text-primary">support@smartcell.com</a>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?php echo base_url()?>/assets/sb-admin2/vendor/jquery/jquery.min.js"></script>
    <script src="<?php echo base_url()?>/assets/sb-admin2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo base_url()?>/assets/sb-admin2/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?php echo base_url()?>/assets/sb-admin2/js/sb-admin-2.min.js"></script>

</body>

</html>