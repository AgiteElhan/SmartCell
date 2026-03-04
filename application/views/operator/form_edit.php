<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Data Operator
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url('operator'); ?>">Operator</a></li>
                <li class="breadcrumb-item active">Edit Data</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-warning">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fa-solid fa-edit"></i> Form Edit Operator
            </h6>
        </div>

        <div class="card-body">
            <form action="<?php echo base_url('operator/edit'); ?>" method="post">
                <input type="hidden" value="<?php echo $record['operator_id']?>" name="id">
                
                <div class="row">
                    <div class="col-md-8">
                        
                        <!-- Alert Info -->
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-info-circle"></i>
                            <strong>Informasi:</strong> Anda sedang mengedit data operator <strong><?php echo $record['nama_lengkap']?></strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fa-solid fa-user text-primary"></i>
                                Nama Operator <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $record['nama_lengkap']?>" placeholder="Masukkan nama lengkap..." required>
                            <small class="form-text text-muted">Masukkan nama lengkap operator</small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fa-solid fa-id-card text-info"></i>
                                Username <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">@</span>
                                </div>
                                <input type="text" name="username" class="form-control" value="<?php echo $record['username']?>" placeholder="Masukkan username..." required>
                            </div>
                            <small class="form-text text-muted">Username untuk login (minimal 5 karakter)</small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fa-solid fa-lock text-warning"></i>
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" id="passwordEdit" class="form-control" placeholder="Masukkan password baru..." required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordEdit">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <small class="form-text text-muted">Password minimal 6 karakter (kosongkan jika tidak ingin mengubah)</small>
                        </div>


                        <hr class="my-4">

                        <div class="form-group mb-0">
                            <button type="submit" name="submit" class="btn btn-warning">
                                <i class="fa-solid fa-save"></i> Update Data
                            </button>

                            <a href="<?php echo base_url('operator'); ?>" class="btn btn-secondary">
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
                                        Username harus tetap unik
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Password akan berubah jika diisi
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Pastikan data sudah benar
                                    </li>
                                </ul>
                                
                                <hr>
                                
                                <h6 class="font-weight-bold text-muted mb-2">
                                    <i class="fa-solid fa-clock"></i> Data Terakhir
                                </h6>
                                <p class="text-muted small mb-1">
                                    <strong>ID:</strong> <?php echo $record['operator_id']?>
                                </p>
                                <p class="text-muted small mb-0">
                                    <strong>Login Terakhir:</strong><br>
                                    <?php echo isset($record['last_login']) ? $record['last_login'] : 'Belum pernah login'; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>
