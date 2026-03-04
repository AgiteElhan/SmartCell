<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-box"></i>
            Tambah Data Produk
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url('produk'); ?>">Produk</a></li>
                <li class="breadcrumb-item active">Tambah Data</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fa-solid fa-plus-circle"></i> Form Tambah Produk Baru
            </h6>
        </div>

        <div class="card-body">
            <form action="" method="post" enctype="multipart/form-data" id="formTambahProduk">
                
                <div class="row">
                    <div class="col-md-8">
                        
                        <!-- Alert Info -->
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-info-circle"></i>
                            <strong>Informasi:</strong> Lengkapi form berikut untuk menambahkan produk baru ke dalam sistem
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <!-- Informasi Dasar Produk -->
                        <div class="card mb-3 border-left-primary">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fa-solid fa-info-circle"></i> Informasi Dasar
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-tag text-primary"></i>
                                                Nama Produk <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" name="nama_produk" class="form-control" placeholder="Masukkan nama produk..." required>
                                            <small class="form-text text-muted">Nama produk yang akan ditampilkan</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-list text-info"></i>
                                                Kategori <span class="text-danger">*</span>
                                            </label>
                                            <select name="kategori_id" class="form-control" required>
                                                <option value="">-- Pilih Kategori --</option>
                                                <?php foreach($kategori as $k): ?>
                                                    <option value="<?= $k->kategori_id ?>"><?= $k->nama_kategori ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <small class="form-text text-muted">Pilih kategori produk</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-copyright text-warning"></i>
                                                Merek
                                            </label>
                                            <input type="text" name="merek" class="form-control" placeholder="Contoh: Samsung, Sony, dll">
                                            <small class="form-text text-muted">Merek atau brand produk</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-cube text-success"></i>
                                                Tipe / Model
                                            </label>
                                            <input type="text" name="tipe" class="form-control" placeholder="Contoh: A50, X-200, dll">
                                            <small class="form-text text-muted">Tipe atau model produk</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Harga dan Stok -->
                        <div class="card mb-3 border-left-success">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold text-success">
                                    <i class="fa-solid fa-dollar-sign"></i> Harga & Stok
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-money-bill-wave text-info"></i>
                                                Harga Beli
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" name="harga_beli" class="form-control" placeholder="0" min="0">
                                            </div>
                                            <small class="form-text text-muted">Harga pembelian dari supplier</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-money-bill text-success"></i>
                                                Harga Jual <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" name="harga_jual" class="form-control" placeholder="0" min="0" required>
                                            </div>
                                            <small class="form-text text-muted">Harga jual ke konsumen</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-boxes text-warning"></i>
                                                Stok Awal <span class="text-danger">*</span>
                                            </label>
                                            <input type="number" name="stok" class="form-control" value="0" min="0" placeholder="0" required>
                                            <small class="form-text text-muted">Jumlah stok awal produk</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Garansi -->
                        <div class="card mb-3 border-left-warning">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold text-warning">
                                    <i class="fa-solid fa-shield-alt"></i> Garansi
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-store text-primary"></i>
                                                Garansi Toko
                                            </label>
                                            <select name="garansi_toko" class="form-control">
                                                <option value="">-- Pilih Garansi Toko --</option>
                                                <option value="30 hari">30 hari</option>
                                                <option value="60 hari">60 hari</option>
                                                <option value="90 hari">90 hari</option>
                                            </select>
                                            <small class="form-text text-muted">Garansi yang diberikan toko</small>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="font-weight-bold">
                                                <i class="fa-solid fa-certificate text-success"></i>
                                                Garansi Resmi
                                            </label>
                                            <select name="garansi_resmi" class="form-control">
                                                <option value="">-- Pilih Garansi Resmi --</option>
                                                <option value="1 tahun">1 tahun</option>
                                                <option value="2 tahun">2 tahun</option>
                                                <option value="3tahun">3 tahun</option>
                                            </select>
                                            <small class="form-text text-muted">Garansi dari distributor resmi</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Deskripsi dan Gambar -->
                        <div class="card mb-3 border-left-info">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold text-info">
                                    <i class="fa-solid fa-image"></i> Deskripsi & Gambar
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fa-solid fa-align-left text-secondary"></i>
                                        Deskripsi Produk
                                    </label>
                                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Masukkan deskripsi lengkap produk..."></textarea>
                                    <small class="form-text text-muted">Jelaskan spesifikasi dan fitur produk</small>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold">
                                        <i class="fa-solid fa-camera text-danger"></i>
                                        Gambar Produk
                                    </label>
                                    <div class="custom-file">
                                        <input type="file" name="gambar_produk" class="custom-file-input" id="gambarProduk" accept="image/*">
                                        <label class="custom-file-label" for="gambarProduk">Pilih gambar...</label>
                                    </div>
                                    <small class="form-text text-muted">
                                        <i class="fa-solid fa-exclamation-circle"></i> Format: JPG, PNG, JPEG (Max: 2MB)
                                    </small>
                                    
                                    <!-- Preview Image -->
                                    <div id="imagePreview" class="mt-3" style="display: none;">
                                        <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="form-group mb-0">
                            <button type="submit" name="submit" class="btn btn-success">
                                <i class="fa-solid fa-save"></i> Simpan Produk
                            </button>

                            <a href="<?php echo base_url('produk'); ?>" class="btn btn-secondary">
                                <i class="fa-solid fa-arrow-left"></i> Kembali
                            </a>

                            <button type="reset" class="btn btn-outline-danger">
                                <i class="fa-solid fa-redo"></i> Reset Form
                            </button>
                        </div>

                    </div>

                    <!-- Sidebar Info -->
                    <div class="col-md-4">
                        <div class="card bg-light border-primary">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary mb-3">
                                    <i class="fa-solid fa-clipboard-check"></i> Panduan Pengisian
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Isi semua field bertanda <span class="text-danger">*</span>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Nama produk harus jelas dan deskriptif
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Pilih kategori yang sesuai
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Harga jual harus lebih dari harga beli
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Upload gambar berkualitas baik
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>