<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-user-plus"></i>
            Tambah Data Operator
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?php echo base_url('operator'); ?>">Operator</a></li>
                <li class="breadcrumb-item active">Tambah Data</li>
            </ol>
        </nav>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fa-solid fa-edit"></i> Form Data Operator
            </h6>
        </div>

        <div class="card-body">
            <form action="<?php echo base_url('operator/post'); ?>" method="post" id="formOperator">

                <div class="row">
                    <div class="col-md-8">
                        
                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fa-solid fa-user text-primary"></i>
                                Nama Operator <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap..." required>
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
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required>
                            </div>
                            <small class="form-text text-muted">Username untuk login (minimal 5 karakter)</small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">
                                <i class="fa-solid fa-lock text-warning"></i>
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password..." required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <small class="form-text text-muted">Password minimal 6 karakter</small>
                        </div>

                        <hr class="my-4">

                        <div class="form-group mb-0">
                            <button type="submit" name="submit" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-save"></i> Simpan Data
                            </button>

                            <a href="<?php echo base_url('operator'); ?>" class="btn btn-secondary btn-sm">
                                <i class="fa-solid fa-arrow-left"></i> Kembali
                            </a>

                            <button type="reset" class="btn btn-warning btn-sm">
                                <i class="fa-solid fa-redo"></i> Reset
                            </button>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary mb-3">
                                    <i class="fa-solid fa-info-circle"></i> Informasi
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Isi semua field yang wajib (*)
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Username harus unik
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Gunakan password yang kuat
                                    </li>
                                    <li class="mb-2">
                                        <i class="fa-solid fa-check-circle text-success"></i>
                                        Data akan tersimpan otomatis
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

<!-- FIX CHART.JS ERROR KHUSUS HALAMAN OPERATOR -->
<canvas id="myAreaChart" style="display:none"></canvas>
<canvas id="myPieChart" style="display:none"></canvas>

