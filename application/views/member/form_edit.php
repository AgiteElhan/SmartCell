<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-user-pen"></i> Edit Member
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('member'); ?>">Member</a></li>
                <li class="breadcrumb-item active">Edit Member</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-lg mb-4 card-edit-enhanced">
                <!-- Card Header -->
                <div class="card-header py-4 bg-gradient-warning d-flex align-items-center">
                    <div class="icon-circle bg-white text-warning mr-3">
                        <i class="fa-solid fa-user-pen"></i>
                    </div>
                    <div>
                        <h6 class="m-0 font-weight-bold text-dark">
                            Form Edit Member
                        </h6>
                        <small class="text-dark">
                            Kode Member: <strong class="badge badge-dark"><?php echo $record['kode_member']; ?></strong>
                        </small>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <!-- Flashdata Success -->
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show alert-edit" role="alert">
                            <i class="fa-solid fa-circle-check"></i>
                            <?php echo $this->session->flashdata('success'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <!-- Flashdata Error -->
                    <?php if($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show alert-edit" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>

                    <!-- Info Box -->
                    <div class="alert alert-info alert-info-custom mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fa-solid fa-circle-info fa-2x mr-3"></i>
                            <div>
                                <strong>Informasi Member</strong>
                                <div class="mt-2">
                                    <small>
                                        <i class="fa-solid fa-calendar-days"></i>
                                        Terdaftar: <strong><?php echo date('d M Y', strtotime($record['tanggal_daftar'])); ?></strong>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="" method="post" id="formEditMember" class="needs-validation" novalidate>
                        <input type="hidden" name="id" value="<?php echo $record['id_member']; ?>">

                        <!-- Kode Member (Readonly) -->
                        <div class="form-group form-group-edit">
                            <label class="form-label">
                                <i class="fa-solid fa-barcode text-warning"></i>
                                Kode Member
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-warning text-dark">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                </div>
                                <input type="text" 
                                       class="form-control form-control-edit bg-light" 
                                       value="<?php echo $record['kode_member']; ?>" 
                                       readonly>
                            </div>
                            <small class="form-text text-muted">
                                <i class="fa-solid fa-circle-info"></i> Kode member tidak dapat diubah
                            </small>
                        </div>

                        <!-- Nama Member -->
                        <div class="form-group form-group-edit">
                            <label class="form-label">
                                <i class="fa-solid fa-user text-warning"></i>
                                Nama Member 
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="nama_member" 
                                   class="form-control form-control-edit" 
                                   value="<?php echo $record['nama_member']; ?>"
                                   placeholder="Contoh: John Doe"
                                   required>
                            <div class="invalid-feedback">
                                Nama member harus diisi!
                            </div>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="form-group form-group-edit">
                            <label class="form-label">
                                <i class="fa-solid fa-venus-mars text-warning"></i>
                                Jenis Kelamin 
                                <span class="text-danger">*</span>
                            </label>
                            <div class="gender-options-edit">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" 
                                           id="editLakiLaki" 
                                           name="jenis_kelamin" 
                                           class="custom-control-input" 
                                           value="L" 
                                           <?php echo ($record['jenis_kelamin'] == 'L') ? 'checked' : ''; ?>
                                           required>
                                    <label class="custom-control-label" for="editLakiLaki">
                                        <i class="fa-solid fa-mars text-info"></i> Laki-Laki
                                    </label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" 
                                           id="editPerempuan" 
                                           name="jenis_kelamin" 
                                           class="custom-control-input" 
                                           value="P" 
                                           <?php echo ($record['jenis_kelamin'] == 'P') ? 'checked' : ''; ?>
                                           required>
                                    <label class="custom-control-label" for="editPerempuan">
                                        <i class="fa-solid fa-venus text-danger"></i> Perempuan
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- No. Handphone -->
                        <div class="form-group form-group-edit">
                            <label class="form-label">
                                <i class="fa-solid fa-phone text-warning"></i>
                                No. Handphone 
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-warning text-dark">
                                        <i class="fa-solid fa-mobile-screen-button"></i>
                                    </span>
                                </div>
                                <input type="text" 
                                       name="no_hp" 
                                       class="form-control form-control-edit" 
                                       value="<?php echo $record['no_hp']; ?>"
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
                        <div class="form-group form-group-edit">
                            <label class="form-label">
                                <i class="fa-solid fa-location-dot text-warning"></i>
                                Alamat 
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" 
                                      class="form-control form-control-edit" 
                                      rows="4" 
                                      placeholder="Masukkan alamat lengkap member..."
                                      required><?php echo $record['alamat']; ?></textarea>
                            <div class="invalid-feedback">
                                Alamat harus diisi!
                            </div>
                            <small class="form-text text-muted">
                                <i class="fa-solid fa-circle-info"></i> Masukkan alamat lengkap beserta kota/kabupaten
                            </small>
                        </div>

                        <!-- Level Member -->
                        <div class="form-group form-group-edit">
                            <label class="form-label">
                                <i class="fa-solid fa-star text-warning"></i>
                                Level Member
                            </label>
                            <select name="level_member" class="form-control form-control-edit select-level-edit">
                                <option value="Bronze" <?php echo ($record['level_member'] == 'Bronze') ? 'selected' : ''; ?>>
                                    🥉 Bronze
                                </option>
                                <option value="Silver" <?php echo ($record['level_member'] == 'Silver') ? 'selected' : ''; ?>>
                                    🥈 Silver
                                </option>
                                <option value="Gold" <?php echo ($record['level_member'] == 'Gold') ? 'selected' : ''; ?>>
                                    🥇 Gold
                                </option>
                                <option value="Platinum" <?php echo ($record['level_member'] == 'Platinum') ? 'selected' : ''; ?>>
                                    💎 Platinum
                                </option>
                            </select>
                            <small class="form-text text-muted">
                                <i class="fa-solid fa-circle-info"></i> Level saat ini: 
                                <strong class="badge badge-warning"><?php echo $record['level_member']; ?></strong>
                            </small>
                        </div>

                        <hr class="divider-edit">

                        <!-- Action Buttons -->
                        <div class="form-group mb-0">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <div class="button-group-edit">
                                    <button type="submit" name="submit" class="btn btn-warning btn-edit-action">
                                        <i class="fas fa-solid fa-save"></i>
                                        Update Member
                                    </button>
                                    <button type="button" class="btn btn-info btn-edit-action btn-reset-edit">
                                        <i class="fa-solid fa-rotate-right"></i>
                                        Reset Perubahan
                                    </button>
                                </div>
                                <a href="<?php echo base_url('member'); ?>" class="btn btn-secondary btn-edit-action">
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
                            <strong>Catatan:</strong> Field yang bertanda (<span class="text-danger">*</span>) wajib diisi
                        </small>
                        <small class="text-muted">
                            <i class="fa-solid fa-clock"></i>
                            Last Update: <strong id="lastUpdate">-</strong>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>