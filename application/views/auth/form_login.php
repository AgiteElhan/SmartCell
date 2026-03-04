<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="SmartCell POS - Sistem Point of Sale Profesional">
    <meta name="author" content="SmartCell">

    <title>SmartCell - Login</title>

    <!-- Font Awesome -->
    <link href="<?php echo base_url('assets/sb-admin2/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    
    <!-- SB Admin 2 CSS -->
    <link href="<?php echo base_url('assets/sb-admin2/css/sb-admin-2.min.css'); ?>" rel="stylesheet">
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
                            
                            <!-- Brand Image Side -->
                            <div class="col-lg-6 d-none d-lg-block bg-login-image">
                                <div class="d-flex align-items-center justify-content-center h-100">
                                    <div class="text-center p-5">
                                        <img src="<?php echo base_url('public/image/logo-remove.png'); ?>" 
                                             alt="SmartCell Logo" 
                                             class="img-fluid mb-4" 
                                             style="max-width: 500px;">
                                        <h2 class="text-white font-weight-bold">SmartCell POS</h2>
                                        <p class="text-white-50">Sistem Point of Sale Profesional</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Login Form Side -->
                            <div class="col-lg-6">
                                <div class="p-5">
                                    
                                    <!-- Header Section -->
                                    <div class="text-center mb-4">
                                        <i class="fas fa-mobile-alt fa-3x text-primary mb-3"></i>
                                        <h1 class="h3 text-gray-900 mb-2 font-weight-bold">Selamat Datang!</h1>
                                        <p class="text-muted mb-4">Masuk ke akun Anda untuk melanjutkan</p>
                                    </div>

                                    <!-- Flash Message (jika ada) -->
                                    <?php if($this->session->flashdata('success')): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i>
                                            <?php echo $this->session->flashdata('success'); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <?php if($this->session->flashdata('error')): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-circle"></i>
                                            <?php echo $this->session->flashdata('error'); ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Login Form -->
                                    <?php echo form_open('auth/login', array('class' => 'user')); ?>
                                        
                                        <!-- Username Field -->
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-primary text-white">
                                                        <i class="fas fa-user"></i>
                                                    </span>
                                                </div>
                                                <input type="text" 
                                                       name="username" 
                                                       class="form-control form-control-user" 
                                                       placeholder="Username"
                                                       value="<?php echo set_value('username'); ?>"
                                                       required
                                                       autocomplete="username"
                                                       autofocus>
                                            </div>
                                            <?php echo form_error('username', '<small class="text-danger ml-3">', '</small>'); ?>
                                        </div>

                                        <!-- Password Field -->
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-primary text-white">
                                                        <i class="fas fa-lock"></i>
                                                    </span>
                                                </div>
                                                <input type="password" 
                                                       name="password" 
                                                       class="form-control form-control-user" 
                                                       placeholder="Password"
                                                       required
                                                       autocomplete="current-password">
                                            </div>
                                            <?php echo form_error('password', '<small class="text-danger ml-3">', '</small>'); ?>
                                        </div>

                                        <!-- Login Button -->
                                        <button type="submit" 
                                                name="submit" 
                                                class="btn btn-primary btn-user btn-block">
                                            <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                                        </button>

                                    <?php echo form_close(); ?>

                                    <hr>

                                    <!-- Additional Links -->
                                    <div class="text-center">
                                        <a class="small" href="<?php echo site_url('auth/forgot_password'); ?>">
                                            <i class="fas fa-key"></i> Lupa Password?
                                        </a>
                                    </div>
                                    <div class="text-center mt-2">
                                        <a class="small" href="<?php echo site_url('auth/register'); ?>">
                                            <i class="fas fa-user-plus"></i> Belum punya akun? Daftar di sini!
                                        </a>
                                    </div>

                                    <!-- Footer -->
                                    <div class="text-center mt-4">
                                        <small class="text-muted">
                                            © <?php echo date('Y'); ?> SmartCell POS. All Rights Reserved.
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
    <script src="<?php echo base_url('assets/sb-admin2/vendor/jquery/jquery.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/sb-admin2/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo base_url('assets/sb-admin2/vendor/jquery-easing/jquery.easing.min.js'); ?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?php echo base_url('assets/sb-admin2/js/sb-admin-2.min.js'); ?>"></script>

    <!-- SweetAlert2 (untuk notifikasi yang lebih cantik - opsional) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom Login Script (jika diperlukan) -->
    <script>
        // Contoh: Tampilkan SweetAlert untuk flash message
        <?php if($this->session->flashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?php echo $this->session->flashdata('success'); ?>',
                timer: 3000,
                showConfirmButton: false
            });
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '<?php echo $this->session->flashdata('error'); ?>',
                confirmButtonColor: '#4e73df'
            });
        <?php endif; ?>
    </script>

</body>

</html>