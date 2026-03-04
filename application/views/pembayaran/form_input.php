<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-folder-plus"></i> Tambah Pembayaran
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('pembayaran'); ?>">Pembayaran</a></li>
                <li class="breadcrumb-item active">Tambah Pembayaran</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg mb-4 card-kategori-form">
                <!-- Card Header -->
                <div class="card-header py-4 bg-gradient-primary d-flex align-items-center">
                    <div class="icon-circle bg-white text-primary mr-3">
                        <i class="fa-solid fa-folder-plus"></i>
                    </div>
                    <div>
                        <h6 class="m-0 font-weight-bold text-white">Form Tambah Pembayaran</h6>
                        <small class="text-white-50">Buat metode pembayaran baru</small>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Flashdata -->
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show alert-kategori" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo base_url('pembayaran/post'); ?>" method="post" id="formKategori" class="needs-validation" novalidate>

                        <!-- Nama Kategori -->
                        <div class="form-group form-group-kategori">
                            <label class="form-label-kategori">
                                <i class="fa-solid fa-tag text-primary"></i>
                                Metode Pembayaran
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper">
                                <input type="text" 
                                       name="metode_pembayaran" 
                                       id="namaKategori"
                                       class="form-control form-control-kategori" 
                                       placeholder="Contoh: QRIS,Tunai,BCA..."
                                       maxlength="50"
                                       required>
                                <div class="invalid-feedback">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    Metode Pembayaran harus diisi!
                                </div>
                                <div class="valid-feedback">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Metode Pembayaran valid!
                                </div>
                            </div>
                        </div>

                        <hr class="divider-kategori">

                        <!-- Action Buttons -->
                        <div class="form-group mb-0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <button type="submit" name="submit" class="btn btn-success btn-kategori-action">
                                    <i class="fa-solid fa-save"></i>
                                    Simpan
                                </button>
                                <div class="btn-group-kategori">
                                    <button type="reset" class="btn btn-warning btn-kategori-action">
                                        <i class="fa-solid fa-eraser"></i>
                                        Reset
                                    </button>
                                    <a href="<?php echo base_url('pembayaran'); ?>" class="btn btn-secondary btn-kategori-action">
                                        <i class="fa-solid fa-arrow-left"></i>
                                        Kembali
                                    </a>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>

                <!-- Card Footer -->
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fa-solid fa-circle-info"></i>
                            Field yang bertanda (<span class="text-danger">*</span>) wajib diisi
                        </small>
                        <small class="text-muted">
                            <i class="fa-solid fa-shield-halved"></i>
                            Data terenkripsi
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>