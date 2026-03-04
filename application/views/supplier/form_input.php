<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-truck-field"></i> Tambah Supplier
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('supplier'); ?>">Supplier</a></li>
                <li class="breadcrumb-item active">Tambah Supplier</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12 mx-auto">
            <div class="card shadow-lg mb-4 card-supplier-form">
                <!-- Card Header -->
                <div class="card-header py-4 bg-gradient-primary d-flex align-items-center">
                    <div class="icon-circle bg-white text-primary mr-3">
                        <i class="fa-solid fa-truck-field"></i>
                    </div>
                    <div>
                        <h6 class="m-0 font-weight-bold text-white">Form Tambah Supplier</h6>
                        <small class="text-white-50">Tambahkan data supplier baru ke sistem</small>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Flashdata -->
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show alert-supplier" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <!-- Info Box -->
                    <div class="alert alert-info alert-info-supplier mb-4">
                        <div class="d-flex align-items-start">
                            <i class="fa-solid fa-lightbulb fa-2x mr-3 text-info"></i>
                            <div>
                                <strong>Tips Pengisian:</strong>
                                <ul class="mb-0 mt-2 pl-3">
                                    <li>Pastikan nomor HP aktif untuk kemudahan komunikasi</li>
                                    <li>Gunakan email yang valid untuk notifikasi otomatis</li>
                                    <li>Isi alamat lengkap beserta kota/kabupaten</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <form action="<?php echo base_url('supplier/post'); ?>" method="post" id="formSupplier" class="needs-validation" novalidate>

                        <!-- Section: Data Utama -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fa-solid fa-building"></i>
                                <span>Data Utama Supplier</span>
                            </div>

                            <div class="row">
                                <!-- Nama Supplier -->
                                <div class="col-md-6">
                                    <div class="form-group form-group-supplier">
                                        <label class="form-label-supplier">
                                            <i class="fa-solid fa-building text-primary"></i>
                                            Nama Supplier 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               name="nama_supplier" 
                                               id="namaSupplier"
                                               class="form-control form-control-supplier" 
                                               placeholder="Contoh: PT. Mencari Cinta Sejati"
                                               maxlength="100"
                                               required>
                                        <div class="invalid-feedback">
                                            <i class="fa-solid fa-triangle-exclamation"></i>
                                            Nama supplier harus diisi!
                                        </div>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-group form-group-supplier">
                                        <label class="form-label-supplier">
                                            <i class="fa-solid fa-envelope text-primary"></i>
                                            Email 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-primary text-white">
                                                    <i class="fa-solid fa-at"></i>
                                                </span>
                                            </div>
                                            <input type="email" 
                                                   name="email" 
                                                   id="emailSupplier"
                                                   class="form-control form-control-supplier" 
                                                   placeholder="boboiboy@email.com"
                                                   required>
                                            <div class="invalid-feedback">
                                                Format email tidak valid!
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">
                                            <i class="fa-solid fa-circle-info"></i> Email akan digunakan untuk korespondensi
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Kontak -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fa-solid fa-phone"></i>
                                <span>Informasi Kontak</span>
                            </div>

                            <div class="row">
                                <!-- No. HP -->
                                <div class="col-md-6">
                                    <div class="form-group form-group-supplier">
                                        <label class="form-label-supplier">
                                            <i class="fa-solid fa-phone text-primary"></i>
                                            Nomor Handphone 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-primary text-white">
                                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                                </span>
                                            </div>
                                            <input type="text" 
                                                   name="no_hp" 
                                                   id="noHpSupplier"
                                                   class="form-control form-control-supplier" 
                                                   placeholder="08xxxxxxxxxx"
                                                   pattern="[0-9]+"
                                                   maxlength="15"
                                                   required>
                                            <div class="invalid-feedback">
                                                Nomor HP harus berupa angka!
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">
                                            <i class="fa-solid fa-circle-info"></i> Format: 08xxxxxxxxxx
                                        </small>
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="col-md-6">
                                    <div class="form-group form-group-supplier">
                                        <label class="form-label-supplier">
                                            <i class="fa-solid fa-location-dot text-primary"></i>
                                            Alamat 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="alamat" 
                                                  id="alamatSupplier"
                                                  class="form-control form-control-supplier" 
                                                  rows="3" 
                                                  placeholder="Jl. Dilan dan milea No. 123, Kota..."
                                                  required></textarea>
                                        <div class="invalid-feedback">
                                            Alamat harus diisi!
                                        </div>
                                        <small class="char-counter-supplier">
                                            <span id="charCountAlamat">0</span> karakter
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section: Informasi Tambahan -->
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fa-solid fa-circle-info"></i>
                                <span>Informasi Tambahan</span>
                            </div>

                            <div class="form-group form-group-supplier">
                                <label class="form-label-supplier">
                                    <i class="fa-solid fa-note-sticky text-primary"></i>
                                    Keterangan
                                </label>
                                <textarea name="keterangan" 
                                          id="keteranganSupplier"
                                          class="form-control form-control-supplier" 
                                          rows="4" 
                                          placeholder="Tambahkan catatan atau keterangan khusus tentang supplier ini..."></textarea>
                                <small class="form-text text-muted">
                                    <i class="fa-solid fa-circle-info"></i> Opsional - Informasi tambahan yang perlu diketahui
                                </small>
                                <small class="char-counter-supplier float-right">
                                    <span id="charCountKeterangan">0</span> karakter
                                </small>
                            </div>
                        </div>


                        <hr class="divider-supplier">

                        <!-- Action Buttons -->
                        <div class="form-group mb-0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="button-group-supplier">
                                    <button type="submit" name="submit" class="btn btn-success btn-supplier-action">
                                        <i class="fa-solid fa-save"></i>
                                        Simpan Supplier
                                    </button>
                                    <button type="reset" class="btn btn-warning btn-supplier-action">
                                        <i class="fa-solid fa-eraser"></i>
                                        Reset Form
                                    </button>
                                </div>
                                <a href="<?php echo base_url('supplier'); ?>" class="btn btn-secondary btn-supplier-action">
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
                            <i class="fa-solid fa-shield-halved"></i>
                            Data terenkripsi & aman
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>