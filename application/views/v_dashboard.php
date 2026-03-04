<?php
$penjualan_bulanan = $penjualan_bulanan ?? 0;
$penjualan_tahunan = $penjualan_tahunan ?? 0;

$persen_stok = ($total_produk > 0)
    ? round(($stok_aman / $total_produk) * 100)
    : 0;
?>

<?php if($this->session->flashdata('login_success')): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Login Berhasil',
        text: '<?= $this->session->flashdata('login_success'); ?>',
        timer: 2000,
        showConfirmButton: false
    });
</script>
<?php endif; ?>




<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-tachometer-alt text-primary"></i> Dashboard
            </h1>
            <p class="mb-0 text-gray-600 small">
                <i class="far fa-clock"></i> <?= date('l, d F Y H:i'); ?>
            </p>
        </div>
    </div>

    <div class="row">

        <!-- Total Penjualan Bulanan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 card-hover">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Penjualan Bulanan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($penjualan_bulanan, 0, ',', '.'); ?>
                            </div>
                            <div class="mt-2">
                                <span class="badge badge-success badge-sm">
                                    <i class="fas fa-arrow-up"></i> 12% dari bulan lalu
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Penjualan Tahunan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 card-hover">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Penjualan Tahunan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?= number_format($penjualan_tahunan, 0, ',', '.'); ?>
                            </div>
                            <div class="mt-2">
                                <span class="badge badge-success badge-sm">
                                    <i class="fas fa-arrow-up"></i> 25% dari tahun lalu
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Persentase Stok Aman -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 card-hover">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Stok Aman
                            </div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                        <?= $persen_stok ?>%
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-info" role="progressbar"
                                            style="width: 75%" aria-valuenow="75" aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2">
                                <small class="text-muted">150 dari 200 produk</small>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Masuk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2 card-hover">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Claim Garansi Masuk
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">18</div>
                            <div class="mt-2">
                                <span class="badge badge-warning badge-sm">
                                    <i class="fas fa-clock"></i> 5 menunggu konfirmasi
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Content Row Kedua - Mini Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2 card-hover">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Stok Menipis
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $stok_menipis ?> Produk
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2 card-hover">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Total Produk
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $total_produk; ?> Item
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2 card-hover">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                                Transaksi Hari Ini
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $transaksi_hari_ini ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 card-hover">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Member Aktif
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $pelanggan_aktif ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Ringkasan Operasional -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-chart-line"></i> Ringkasan Operasional Toko
                    </h6>
                </div>
                <div class="card-body">

                    <!-- STOK -->
                    <h4 class="small font-weight-bold">
                        Ketersediaan Stok Barang
                        <span class="float-right">
                            <span class="badge badge-success">
                                <?= $persen_stok ?>%
                            </span>
                        </span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-success"
                            style="width: <?= $persen_stok ?>%"></div>
                    </div>

                    <!-- PENJUALAN HARI INI -->
                    <h4 class="small font-weight-bold">
                        Penjualan Hari Ini
                        <span class="float-right">
                            <span class="badge badge-info">
                                <?= $persen_harian ?>%
                            </span>
                        </span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-info"
                            style="width: <?= $persen_harian ?>%"></div>
                    </div>

                    <!-- PRODUK TERJUAL -->
                    <h4 class="small font-weight-bold">
                        Produk Terjual Bulan Ini
                        <span class="float-right">
                            <span class="badge badge-warning">
                                <?= $persen_produk ?>%
                            </span>
                        </span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-warning"
                            style="width: <?= $persen_produk ?>%"></div>
                    </div>

                    <!-- TRANSAKSI -->
                    <h4 class="small font-weight-bold">
                        Transaksi Berhasil
                        <span class="float-right">
                            <span class="badge badge-primary">
                                <?= $persen_transaksi ?>%
                            </span>
                        </span>
                    </h4>
                    <div class="progress">
                        <div class="progress-bar bg-primary"
                            style="width: <?= $persen_transaksi ?>%"></div>
                    </div>

                </div>
            </div>
        </div>


        <!-- Informasi Toko -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-info">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-store"></i> Informasi Toko
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-mobile-alt fa-3x text-primary mb-2"></i>
                        <h5 class="font-weight-bold text-primary">SmartCell</h5>
                    </div>

                    <div class="alert alert-light border-left-primary shadow-sm">
                        <p class="mb-2">
                            <i class="fas fa-check-circle text-success"></i>
                            <strong>SmartCell</strong> adalah toko yang menyediakan berbagai produk handphone,
                            laptop, dan aksesoris dengan kualitas terpercaya dan harga kompetitif.
                        </p>
                    </div>

                    <div class="row text-center mt-3">
                        <div class="col-4">
                            <div class="border-right">
                                <i class="fas fa-box text-primary fa-2x mb-2"></i>
                                <p class="mb-0 small font-weight-bold">Stok Terintegrasi</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border-right">
                                <i class="fas fa-chart-bar text-success fa-2x mb-2"></i>
                                <p class="mb-0 small font-weight-bold">Laporan Real-time</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-shield-alt text-info fa-2x mb-2"></i>
                            <p class="mb-0 small font-weight-bold">Data Aman</p>
                        </div>
                    </div>

                    <hr>

                    <p class="mb-0 text-gray-600 small text-center">
                        <i class="fas fa-info-circle text-primary"></i>
                        Dashboard ini membantu dalam memantau ketersediaan barang,
                        aktivitas penjualan, serta performa toko secara real-time.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- Content Row - Quick Actions -->
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-gradient-dark">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-bolt"></i> Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="<?= base_url('penjualan'); ?>" class="btn btn-primary btn-icon-split btn-lg w-100 shadow-sm">
                                <span class="icon text-white-50">
                                    <i class="fas fa-plus"></i>
                                </span>
                                <span class="text">Transaksi Baru</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="<?= base_url('produk'); ?>" class="btn btn-success btn-icon-split btn-lg w-100 shadow-sm">
                                <span class="icon text-white-50">
                                    <i class="fas fa-boxes"></i>
                                </span>
                                <span class="text">Kelola Stok</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="<?= base_url('stok'); ?>" class="btn btn-info btn-icon-split btn-lg w-100 shadow-sm">
                                <span class="icon text-white-50">
                                    <i class="fas fa-file-invoice"></i>
                                </span>
                                <span class="text">Lihat Laporan</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="<?= base_url('penjualan'); ?>" class="btn btn-warning btn-icon-split btn-lg w-100 shadow-sm">
                                <span class="icon text-white-50">
                                    <i class="fas fa-shopping-cart"></i>
                                </span>
                                <span class="text">Order Masuk</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

