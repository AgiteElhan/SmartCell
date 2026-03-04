<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-pen-to-square"></i> Edit Kategori
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('kategori'); ?>">Kategori</a></li>
                <li class="breadcrumb-item active">Edit Kategori</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg mb-4 card-kategori-edit">
                <!-- Card Header -->
                <div class="card-header py-4 bg-gradient-warning d-flex align-items-center">
                    <div class="icon-circle bg-white text-warning mr-3">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h6 class="m-0 font-weight-bold text-dark">Form Edit Kategori</h6>
                        <small class="text-dark">
                            ID: <strong class="badge badge-dark">#<?php echo $record['kategori_id']; ?></strong>
                        </small>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Flashdata -->
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show alert-kategori-edit" role="alert">
                            <i class="fa-solid fa-circle-check"></i>
                            <?php echo $this->session->flashdata('success'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show alert-kategori-edit" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <!-- Info Box -->
                    <div class="alert alert-warning alert-info-edit mb-4">
                        <div class="d-flex align-items-start">
                            <i class="fa-solid fa-circle-info fa-2x mr-3 text-warning"></i>
                            <div>
                                <strong>Informasi Edit:</strong>
                                <ul class="mb-0 mt-2 pl-3">
                                    <li>Pastikan nama kategori tidak sama dengan yang sudah ada</li>
                                    <li>Perubahan akan mempengaruhi produk yang terkait</li>
                                    <li>Nama kategori akan otomatis dikapitalisasi</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <form action="<?php echo base_url('kategori/edit'); ?>" method="post" id="formEditKategori" class="needs-validation" novalidate>
                        <input type="hidden" value="<?php echo $record['kategori_id']; ?>" name="id" id="kategoriId">

                        <!-- Nama Kategori -->
                        <div class="form-group form-group-kategori-edit">
                            <label class="form-label-kategori-edit">
                                <i class="fa-solid fa-tag text-warning"></i>
                                Nama Kategori 
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper-edit">
                                <input type="text" 
                                       name="nama_kategori" 
                                       id="namaKategoriEdit"
                                       class="form-control form-control-kategori-edit" 
                                       value="<?php echo $record['nama_kategori']; ?>"
                                       placeholder="Masukkan nama kategori..."
                                       maxlength="50"
                                       required>
                                <div class="invalid-feedback">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    Nama kategori harus diisi!
                                </div>
                                <div class="valid-feedback">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Nama kategori valid!
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="form-text text-muted">
                                    <i class="fa-solid fa-circle-info"></i> Maksimal 50 karakter
                                </small>
                                <small class="char-counter-kategori-edit text-muted">
                                    <span id="charCountEdit">0</span>/50
                                </small>
                            </div>
                        </div>


                        <hr class="divider-kategori-edit">

                        <!-- Action Buttons -->
                        <div class="form-group mb-0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="btn-group-edit">
                                    <button type="submit" name="submit" class="btn btn-warning btn-kategori-edit-action">
                                        <i class="fa-solid fa-save"></i>
                                        Update Kategori
                                    </button>
                                    <button type="button" class="btn btn-info btn-kategori-edit-action btn-reset-kategori">
                                        <i class="fa-solid fa-rotate-left"></i>
                                        Reset
                                    </button>
                                </div>
                                <a href="<?php echo base_url('kategori'); ?>" class="btn btn-secondary btn-kategori-edit-action">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    Kembali
                                </a>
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
                            <i class="fa-solid fa-clock"></i>
                            Last Update: <strong id="lastUpdateEdit">-</strong>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>