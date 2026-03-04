<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-user-plus"></i> Tambah Member
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('member'); ?>">Member</a></li>
                <li class="breadcrumb-item active">Tambah Member</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg mb-4 card-form-enhanced">
                <div class="card-header py-4 bg-gradient-primary d-flex align-items-center">
                    <div class="icon-circle bg-white text-primary mr-3">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <h6 class="m-0 font-weight-bold text-white">Form Tambah Member Baru</h6>
                        <small class="text-white-50">Lengkapi formulir di bawah ini dengan benar</small>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Flashdata untuk error validasi -->
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show alert-form" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo base_url('member/post'); ?>" method="post">
                        
                        <!-- Nama Member -->
                        <div class="form-group form-group-enhanced">
                            <label class="form-label">
                                <i class="fa-solid fa-user text-primary"></i>
                                Nama Member 
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="nama_member" 
                                   class="form-control form-control-enhanced" 
                                   placeholder="Contoh: Tony Stark"
                                   required>
                            <div class="invalid-feedback">
                                Nama member harus diisi!
                            </div>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group form-group-enhanced">
                            <label class="form-label">
                                <i class="fa-solid fa-venus-mars text-primary"></i>
                                Jenis Kelamin 
                                <span class="text-danger">*</span>
                            </label>
                            <div class="gender-options">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" 
                                           id="lakiLaki" 
                                           name="jenis_kelamin" 
                                           class="custom-control-input" 
                                           value="L" 
                                           required>
                                    <label class="custom-control-label" for="lakiLaki">
                                        <i class="fa-solid fa-mars text-info"></i> Laki-Laki
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" 
                                           id="perempuan" 
                                           name="jenis_kelamin" 
                                           class="custom-control-input" 
                                           value="P" 
                                           required>
                                    <label class="custom-control-label" for="perempuan">
                                        <i class="fa-solid fa-venus text-danger"></i> Perempuan
                                    </label>
                                </div>
                            </div>
                            <!-- <div class="invalid-feedback d-block" id="genderError" style="display:none!important;">
                                Pilih jenis kelamin!
                            </div> -->
                        </div>

                        <!-- No. Handphone -->
                        <div class="form-group form-group-enhanced">
                            <label class="form-label">
                                <i class="fa-solid fa-phone text-primary"></i>
                                No. Handphone 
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
                                       class="form-control form-control-enhanced" 
                                       placeholder="08xxxxxxxxxx"
                                       pattern="[0-9]+"
                                       maxlength="15"
                                       required>
                                <div class="invalid-feedback">
                                    No. handphone harus diisi dengan angka!
                                </div>
                            </div>
                            <small class="form-text text-muted">
                                <i class="fa-solid fa-circle-info"></i> Format: 08xxxxxxxxxx (hanya angka)
                            </small>
                        </div>

                        <!-- Alamat -->
                        <div class="form-group form-group-enhanced">
                            <label class="form-label">
                                <i class="fa-solid fa-location-dot text-primary"></i>
                                Alamat 
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" 
                                      class="form-control form-control-enhanced" 
                                      rows="4" 
                                      placeholder="Masukkan alamat lengkap member..."
                                      required></textarea>
                            <div class="invalid-feedback">
                                Alamat harus diisi!
                            </div>
                            <small class="form-text text-muted">
                                <i class="fa-solid fa-circle-info"></i> Masukkan alamat lengkap beserta kota/kabupaten
                            </small>
                        </div>

                        <!-- Level Member -->
                        <div class="form-group form-group-enhanced">
                            <label class="form-label">
                                <i class="fa-solid fa-star text-primary"></i>
                                Level Member
                            </label>
                            <select name="level_member" class="form-control form-control-enhanced select-level">
                                <option value="Bronze" data-icon="🥉">Bronze</option>
                                <option value="Silver" data-icon="🥈" selected>Silver</option>
                                <option value="Gold" data-icon="🥇">Gold</option>
                                <option value="Platinum" data-icon="💎">Platinum</option>
                            </select>
                            <small class="form-text text-muted">
                                <i class="fa-solid fa-circle-info"></i> Level default adalah Silver
                            </small>
                        </div>

                        <hr class="divider">

                        <!-- Action Buttons -->
                        <div class="form-group mb-0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <div class="button-group">
                                    <input type="hidden" name="tes_post" value="MASUK">

                                    <button type="submit" name="submit" class="btn btn-success btn-form-action">
                                        <i class="fas fa-solid fa-save"></i>
                                        Simpan Member
                                    </button>
                                    <button type="reset" class="btn btn-warning btn-form-action">
                                        <i class="fa-solid fa-rotate-right"></i>
                                        Reset Form
                                    </button>
                                </div>
                                <a href="<?php echo base_url('member'); ?>" class="btn btn-secondary btn-form-action">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    Kembali
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Card Footer dengan Info -->
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="fa-solid fa-circle-info"></i>
                        <strong>Catatan:</strong> Field yang bertanda (<span class="text-danger">*</span>) wajib diisi
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>