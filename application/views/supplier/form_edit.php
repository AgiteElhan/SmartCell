<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-warehouse"></i>
            Edit Data Supplier
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url('supplier'); ?>">Supplier</a></li>
                <li class="breadcrumb-item active">Edit Data</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-warning">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fa-solid fa-edit"></i> Form Edit Supplier
            </h6>
        </div>

        <div class="card-body">
            <form action="<?php echo base_url('supplier/edit'); ?>" method="post" id="formEditSupplier">
                <input type="hidden" value="<?php echo $record['id_supplier']?>" name="id">
                
                <div class="row">
                    <div class="col-md-8">
                        
                        <!-- Alert Info -->
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-info-circle"></i>
                            <strong>Informasi:</strong> Anda sedang mengedit data supplier <strong><?php echo $record['nama_supplier']?></strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fa-solid fa-building text-primary"></i>
                                Nama Supplier <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_supplier" class="form-control" value="<?php echo $record['nama_supplier']?>" placeholder="Masukkan nama supplier..." required>
                            <small class="form-text text-muted">Masukkan nama lengkap perusahaan supplier</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fa-solid fa-phone text-success"></i>
                                        Nomor Handphone <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-mobile-alt"></i>
                                            </span>
                                        </div>
                                        <input type="text" name="no_hp" class="form-control" value="<?php echo $record['no_hp']?>" placeholder="08xxxxxxxxxx" required>
                                    </div>
                                    <small class="form-text text-muted">Nomor telepon yang dapat dihubungi</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fa-solid fa-envelope text-info"></i>
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">@</span>
                                        </div>
                                        <input type="email" name="email" class="form-control" value="<?php echo $record['email']?>" placeholder="contoh@email.com" required>
                                    </div>
                                    <small class="form-text text-muted">Email aktif untuk korespondensi</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fa-solid fa-map-marker-alt text-danger"></i>
                                Alamat <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap supplier..." required><?php echo $record['alamat']?></textarea>
                            <small class="form-text text-muted">Alamat lengkap untuk pengiriman atau kunjungan</small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fa-solid fa-sticky-note text-warning"></i>
                                Keterangan
                            </label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan tambahan (opsional)..."><?php echo $record['keterangan']?></textarea>
                            <small class="form-text text-muted">Informasi tambahan tentang supplier (opsional)</small>
                        </div>

                        <hr class="my-4">

                        <div class="form-group mb-0">
                            <button type="submit" name="submit" class="btn btn-warning">
                                <i class="fa-solid fa-save"></i> Update Data
                            </button>

                            <a href="<?php echo base_url('supplier'); ?>" class="btn btn-secondary">
                                <i class="fa-solid fa-arrow-left"></i> Kembali
                            </a>

                            <button type="reset" class="btn btn-outline-danger">
                                <i class="fa-solid fa-redo"></i> Reset
                            </button>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light border-warning">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-warning mb-3">
                                    <i class="fa-solid fa-info-circle"></i> Informasi Edit
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Data akan diupdate sesuai perubahan
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Pastikan nomor HP valid
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Email harus format yang benar
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Periksa kembali sebelum menyimpan
                                    </li>
                                </ul>
                                
                                <hr>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>