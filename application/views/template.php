<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?= isset($title) ? $title : "SmartCell"; ?></title>



    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo base_url('assets/css/custom.css'); ?>">

    <link rel="stylesheet" href="<?= base_url('assets/css/retur_pembelian.css'); ?>">
    <link href="<?php echo base_url() ?>/assets/sb-admin2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <link href="<?php echo base_url() ?>/assets/sb-admin2/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo base_url('dashboard'); ?>">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fa-solid fa-laptop-medical"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SmartCell</div>
            </a>

            <hr class="sidebar-divider my-0">

            <!-- Dashboard -->
            <li class="nav-item <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('dashboard'); ?>">
                    <i class="fa-solid fa-house-user"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Data Master</div>

            <li class="nav-item <?= ($this->uri->segment(1) == 'operator') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('operator'); ?>">
                    <i class="fas fa-solid fa-user"></i>
                    <span>Data Operator</span>
                </a>
            </li>

            <li class="nav-item <?= ($this->uri->segment(1) == 'member') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('member'); ?>">
                    <i class="fa-solid fa-users"></i>
                    <span>Data Member</span>
                </a>
            </li>

            <li class="nav-item <?= ($this->uri->segment(1) == 'kategori') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('kategori'); ?>">
                    <i class="fas fa-solid fa-list"></i>
                    <span>Data Kategori</span>
                </a>
            </li>

            <li class="nav-item <?= ($this->uri->segment(1) == 'supplier') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('supplier'); ?>">
                    <i class="fa-solid fa-warehouse"></i>
                    <span>Data Supplier</span>
                </a>
            </li>

            <li class="nav-item <?= ($this->uri->segment(1) == 'produk') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('produk'); ?>">
                    <i class="fa-solid fa-laptop-file"></i>
                    <span>Data Produk</span>
                </a>
            </li>

            <li class="nav-item <?= ($this->uri->segment(1) == 'pembayaran') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('pembayaran'); ?>">
                    <i class="fa-solid fa-money-bill"></i>
                    <span>Data Metode Pembayaran</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Transaksi</div>

            <li class="nav-item <?= ($this->uri->segment(1) == 'pembelian') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('pembelian'); ?>">
                    <i class="fa-solid fa-basket-shopping"></i>
                    <span>Transaksi Pembelian</span>
                </a>
            </li>

            <li class="nav-item <?= ($this->uri->segment(1) == 'penjualan') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('penjualan'); ?>">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Transaksi Penjualan</span>
                </a>
            </li>

            <li class="nav-item <?= ($this->uri->segment(1) == 'retur') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('retur'); ?>">
                    <i class="fa-solid fa-backward"></i>
                    <span>Return Pembelian</span>
                </a>
            </li>

            <li class="nav-item <?= ($this->uri->segment(1) == 'claim') ? 'active' : '' ?>">
                <a class="nav-link" href="<?php echo base_url('claim'); ?>">
                    <i class="fa-solid fa-award"></i>
                    <span>Klaim Garansi</span>
                </a>
            </li>

            <!-- Menu Laporan -->
            <li class="nav-item <?= ($this->uri->segment(1) == 'stok') ? 'active' : '' ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseLaporan"
                aria-expanded="true" aria-controls="collapseLaporan">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Laporan</span>
                </a>

                <div id="collapseLaporan"
                    class="collapse <?= ($this->uri->segment(1) == 'stok') ? 'show' : '' ?>">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?= ($this->uri->segment(1) == 'stok') ? 'active' : '' ?>"
                        href="<?= base_url('stok') ?>">
                            Laporan Stok
                        </a>
                    </div>
                </div>
            </li>



            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>

        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Divider -->
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Tombol Logout untuk Mobile (langsung terlihat) -->
                        <li class="nav-item d-block d-sm-none">
                            <a class="nav-link" href="#" data-toggle="modal">
                                <i class="fas fa-sign-out-alt text-gray-600"></i> Logout
                            </a>
                        </li>

                        <!-- User Dropdown (Desktop Only) -->
                        <li class="nav-item dropdown no-arrow d-none d-sm-block">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                                <span class="mr-2 d-none d-lg-inline text-gray-600 small font-weight-bold">
                                    <?php echo $this->session->userdata('nama_lengkap') ? 
                                            $this->session->userdata('nama_lengkap') : 
                                            $this->session->userdata('username'); ?>
                                </span>
                            </a>

                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" id="btn-logout">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                                </a>

                            </div>
                        </li>
                    </ul>
                </nav>


                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <?php echo $contents; ?>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; SmartCell 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="<?= base_url('assets/css/kasir.css') ?>" rel="stylesheet">

    <script>
        const BASE_URL = "<?= base_url(); ?>";
    </script>
    

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if ($this->session->flashdata('swal')): ?>
    <script>
        Swal.fire({
            icon: '<?= $this->session->flashdata('swal')['icon']; ?>',
            title: '<?= $this->session->flashdata('swal')['title']; ?>',
            text: '<?= $this->session->flashdata('swal')['text']; ?>',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    <?php endif; ?>

    <script src="<?= base_url('assets/sb-admin2/vendor/jquery/jquery.min.js'); ?>"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="<?= base_url('assets/js/kasir.js'); ?>"></script>

    <script src="<?= base_url('assets/sb-admin2/vendor/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
    <script src="<?= base_url('assets/sb-admin2/vendor/jquery-easing/jquery.easing.min.js'); ?>"></script>
    <script src="<?= base_url('assets/sb-admin2/js/sb-admin-2.min.js'); ?>"></script>

    <?php if (!empty($load_chart)): ?>
        <script src="<?= base_url('assets/sb-admin2/vendor/chart.js/Chart.min.js'); ?>"></script>
        <script src="<?= base_url('assets/sb-admin2/js/demo/chart-area-demo.js'); ?>"></script>
        <script src="<?= base_url('assets/sb-admin2/js/demo/chart-pie-demo.js'); ?>"></script>
    <?php endif; ?>


    <script src="<?= base_url('assets/js/custom.js'); ?>"></script>
    <script src="<?= base_url('assets/js/retur_pembelian.js'); ?>"></script>

    <script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-delete-member');
        if (!btn) return;

        e.preventDefault();

        Swal.fire({
            title: 'Yakin?',
            text: 'Data member akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = btn.dataset.url;
            }
        });
    });
    </script>

    <script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-delete-operator');
        if (!btn) return;

        e.preventDefault();

        Swal.fire({
            title: 'Yakin?',
            text: 'Data Operator akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = btn.dataset.url;
            }
        });
    });
    </script>
    
    <script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-delete-kategori');
        if (!btn) return;

        e.preventDefault();

        Swal.fire({
            title: 'Yakin?',
            text: 'Data Kategori akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = btn.dataset.url;
            }
        });
    });
    </script>
    
    <script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-delete-supplier');
        if (!btn) return;

        e.preventDefault();

        Swal.fire({
            title: 'Yakin?',
            text: 'Data Supplier akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = btn.dataset.url;
            }
        });
    });
    </script>

    <script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-delete-pembayaran');
        if (!btn) return;

        e.preventDefault();

        Swal.fire({
            title: 'Yakin?',
            text: 'Data Metode Pembayaran akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = btn.dataset.url;
            }
        });
    });
    </script>

    <script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-delete-produk');
        if (!btn) return;

        e.preventDefault();

        Swal.fire({
            title: 'Yakin?',
            text: 'Data Produk akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = btn.dataset.url;
            }
        });
    });
    </script>

    <?php if($this->session->flashdata('login_success')): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Login!',
                text: '<?= $this->session->flashdata('login_success'); ?>',
                showConfirmButton: false,
                timer: 2000
            });
        </script>
    <?php endif; ?>
    <?php if($this->session->flashdata('login_error')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '<?= $this->session->flashdata('login_error'); ?>',
                confirmButtonText: 'Coba Lagi'
            });
        </script>
    <?php endif; ?>

    <script>
    document.getElementById('btn-logout').addEventListener('click', function(e){
        e.preventDefault(); // mencegah link default
        Swal.fire({
            title: 'Apakah Anda yakin ingin logout?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url("auth/logout"); ?>';
            }
        })
    });
    </script>
</body>

</html>