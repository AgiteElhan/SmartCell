<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-shopping-cart"></i> Transaksi Pembelian
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('pembelian'); ?>">Pembelian</a></li>
                <li class="breadcrumb-item active">Form Pembelian</li>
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
                        <h6 class="m-0 font-weight-bold text-white">Form Transaksi Pembelian</h6>
                        <small class="text-white-50">Lengkapi form di bawah untuk mencatat pembelian barang</small>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <form method="post" action="<?= base_url('pembelian/save') ?>" id="formPembelian">
                        
                        <!-- Info Section -->
                        <div class="info-section mb-4">
                            <h6 class="section-title">
                                <i class="fa-solid fa-info-circle"></i> Informasi Pembelian
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="fa-solid fa-calendar"></i> Tanggal Pembelian
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" name="tanggal" class="form-control form-control-lg" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">
                                            <i class="fa-solid fa-truck"></i> Supplier
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="id_supplier" class="form-control form-control-lg select-supplier" required>
                                            <option value="">-- Pilih Supplier --</option>
                                            <?php foreach ($supplier as $s): ?>
                                                <option value="<?= $s->id_supplier ?>"><?= $s->nama_supplier ?></option>
                                            <?php endforeach ?>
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
                                    <i class="fa-solid fa-box"></i> Detail Barang
                                </h6>
                                <button type="button" class="btn btn-success btn-sm" id="addRow">
                                    <i class="fa-solid fa-plus"></i> Tambah Baris
                                </button>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered" id="tablePembelian">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="35%">
                                                <i class="fa-solid fa-box"></i> Nama Barang
                                            </th>
                                            <th width="15%">
                                                <i class="fa-solid fa-hashtag"></i> Qty
                                            </th>
                                            <th width="20%">
                                                <i class="fa-solid fa-money-bill"></i> Harga Beli
                                            </th>
                                            <th width="20%">
                                                <i class="fa-solid fa-calculator"></i> Subtotal
                                            </th>
                                            <th width="10%" class="text-center">
                                                <i class="fa-solid fa-cog"></i> Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="item-row">
                                            <td>
                                                <select name="id_produk[]" class="form-control select-produk produk" required>
                                                    <option value="">-- Pilih Barang --</option>
                                                    <?php foreach ($produk as $p): ?>
                                                        <option value="<?= $p->id_produk ?>"><?= $p->nama_produk ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="qty[]" class="form-control qty" placeholder="0" min="1" required>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Rp.</span>
                                                    </div>
                                                    <input type="number" name="harga_beli[]" class="form-control harga" placeholder="0" min="0" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text loading-price" style="display:none;">
                                                            <i class="fa-solid fa-spinner fa-spin"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Rp.</span>
                                                    </div>
                                                    <input type="number" name="subtotal[]" class="form-control subtotal" placeholder="0" readonly>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove" title="Hapus baris">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="thead-light">
                                        <tr>
                                            <td colspan="3" class="text-right font-weight-bold">
                                                <i class="fa-solid fa-calculator"></i> TOTAL PEMBELIAN:
                                            </td>
                                            <td colspan="2">
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Rp.</span>
                                                    </div>
                                                    <input type="text" name="total_pembelian" id="total" class="form-control form-control-lg font-weight-bold text-primary" readonly>
                                                </div>
                                            </td>
                                        </tr>
                                    </tfoot>

                                </table>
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
function hitung() {
    let total = 0;
    $('.subtotal').each(function() {
        total += Number($(this).val());
    });
    $('#total').val(total);
}

$(document).on('input', '.qty, .harga', function() {
    let row = $(this).closest('tr');
    let qty = row.find('.qty').val();
    let harga = row.find('.harga').val();
    row.find('.subtotal').val(qty * harga);
    hitung();
});

$('#addRow').click(function() {
    $('#tablePembelian tbody').append($('#tablePembelian tbody tr:first').clone());
});

$(document).on('click', '.remove', function() {
    if ($('#tablePembelian tbody tr').length > 1) {
        $(this).closest('tr').remove();
        hitung();
    }
});
</script>

<script>
$(document).on('change', '.produk', function() {
    let row = $(this).closest('tr');
    let id_produk = $(this).val();

    if (id_produk !== '') {
        $.ajax({
            url: "<?= base_url('pembelian/getHargaProduk') ?>",
            type: "POST",
            data: { id_produk: id_produk },
            dataType: "json",
            success: function(res) {
                row.find('.harga').val(res.harga_beli);
                
                let qty = row.find('.qty').val() || 0;
                row.find('.subtotal').val(qty * res.harga_beli);
                hitung();
            }
        });
    }
});
</script>