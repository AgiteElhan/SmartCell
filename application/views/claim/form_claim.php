<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-award"></i> Transaksi Claim Garansi
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('claim'); ?>">Claim Garansi</a></li>
                <li class="breadcrumb-item active">Form Claim Garansi</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-lg mb-4 card-form-pembelian">
                <div class="card-header py-4 bg-gradient-primary d-flex align-items-center">
                    <div class="icon-circle bg-white text-primary mr-3">
                        <i class="fa-solid fa-shopping-cart"></i>
                    </div>
                    <div>
                        <h6 class="m-0 font-weight-bold text-white">Form Transaksi Claim Garansi</h6>
                        <small class="text-white-50">Lengkapi form di bawah mengajukan Claim Garansi</small>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <form method="post" action="<?= base_url('claim/save') ?>" id="formClaim">
                        
                        <!-- Info Section -->
                        <div class="info-section mb-4">
                            <h6 class="section-title">
                                <i class="fa-solid fa-info-circle"></i> Informasi Claim Garansi
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="fa-solid fa-calendar"></i> Tanggal Claim Garansi
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" name="tanggal" class="form-control form-control-lg" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="fa-solid fa-truck"></i> Nomor Nota
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="id_penjualan" id="id_penjualan" class="form-control" required>
                                            <option value="">-- Pilih No Faktur --</option>
                                            <?php foreach ($penjualan as $p): ?>
                                                <option value="<?= $p->id_penjualan ?>"><?= $p->no_nota ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="divider">

                        <!-- Detail Barang Section -->
                        <div class="detail-section mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="section-title mb-0">
                                    <i class="fa-solid fa-box"></i> Detail Produk Yang ingin claim garansi
                                </h6>
                                <button type="button" class="btn btn-success btn-sm" id="addRow">
                                    <i class="fa-solid fa-plus"></i> Tambah Baris
                                </button>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="tablePenjualan">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="35%">
                                                <i class="fa-solid fa-box"></i> Nama Produk
                                            </th>
                                            <th width="15%">
                                                <i class="fa-solid fa-hashtag"></i> Tanggal Beli
                                            </th>
                                            <th width="15%">
                                                <i class="fa-solid fa-money-bill"></i> Jenis Garansi
                                            </th>
                                            <th width="15%">
                                                <i class="fa-solid fa-money-bill"></i> Masa Garansi
                                            </th>
                                            <th width="20%">
                                                <i class="fa-solid fa-calculator"></i> Keluhan
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Baris akan diisi otomatis via JS -->
                                    </tbody>
                                </table>
                            </div>
                            <div class="form-group">
                                <label>Keterangan</label>
                                <textarea class="form-control" name="keterangan" rows="3"></textarea>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions mt-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-save"></i> Simpan Transaksi
                                </button>
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {

    $('#id_penjualan').on('change', function() {
        let id = $(this).val();
        if(id === '') { $('#tablePenjualan tbody').html(''); return; }

        $.ajax({
            url: '<?= base_url("claim/get_detail") ?>',
            type: 'POST',
            data: { id_penjualan: id },
            dataType: 'json',
            success: function(data) {
                let html = '';
                $.each(data, function(i, item) {
                    html += `<tr>
                        <td>
                            <input type="hidden" name="id_produk[]" value="${item.id_produk}">
                            <input type="text" class="form-control" value="${item.nama_produk}" readonly>
                        </td>
                        <td>
                            <input type="text" class="form-control" value="${item.tanggal_beli}" readonly>
                        </td>
                        <td>
                            <select name="jenis_garansi[]" class="form-control" required>
                                <option value="Toko">Toko</option>
                                <option value="Resmi">Resmi</option>
                            </select>
                        </td>
                        <td>
                            <small>
                                Toko: ${item.garansi_toko} Hari<br>
                                Resmi: ${item.garansi_resmi} Hari
                            </small>
                        </td>
                        <td>
                            <input type="text" name="keluhan[]" class="form-control" required>
                        </td>
                    </tr>`;
                });
                $('#tablePenjualan tbody').html(html);
            }
        });
    });

});
</script>
