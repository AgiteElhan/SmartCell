<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-cash-register text-primary"></i> Kasir
        </h1>
    </div>

    <?php echo form_open('penjualan/store', ['id' => 'formPenjualan']); ?>
    <input type="hidden" name="no_nota" value="<?= $nota ?>">
    <input type="hidden" name="diskon_member" id="diskon_member_input" value="0">

    <div class="row">
        <!-- KIRI: Product Catalog -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-boxes"></i> Katalog Produk
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Search Bar -->
                    <div class="mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="text" id="searchProduct" class="form-control" placeholder="Cari produk...">
                        </div>
                    </div>

                    <!-- Product Grid -->
                    <div class="row" id="productGrid">
                        <?php foreach($produk as $p): ?>
                        <div class="col-md-4 col-sm-6 mb-3 product-item" data-nama="<?= strtolower($p->nama_produk) ?>">
                            <div class="card product-card h-100 shadow-sm" 
                                data-id="<?= $p->id_produk ?>" 
                                data-nama="<?= $p->nama_produk ?>" 
                                data-harga="<?= $p->harga_jual ?>"
                                data-stok="<?= $p->stok ?>">
                                <div class="product-img-wrapper">
                                    <?php if(!empty($p->gambar_produk)): ?>
                                    <img src="<?= base_url('assets/images/produk/'.$p->gambar_produk) ?>" class="card-img-top product-img" alt="<?= $p->nama_produk ?>">
                                    <?php else: ?>
                                    <div class="card-img-top product-img-placeholder">
                                        <i class="fas fa-image fa-3x text-muted"></i>
                                    </div>
                                    <?php endif; ?>
                                    <div class="product-stock-badge">
                                        Stok: <?= $p->stok ?>
                                    </div>
                                </div>
                                <div class="card-body p-2">
                                    <h6 class="product-title mb-1"><?= $p->nama_produk ?></h6>
                                    <!-- Tambahkan deskripsi di sini -->
                                    <p class="product-description mb-1 text-muted" style="font-size: 0.85rem;">
                                        <?= !empty($p->deskripsi) ? $p->deskripsi : 'Deskripsi tidak tersedia'; ?>
                                    </p>
                                    <div class="product-price">Rp <?= number_format($p->harga_jual, 0, ',', '.') ?></div>
                                    <button type="button" class="btn btn-sm btn-primary btn-block btn-add-product mt-2" <?= ($p->stok <= 0) ? 'disabled' : '' ?>>
                                        <i class="fas fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
        </div>

        <!-- KANAN: Cart & Payment -->
        <div class="col-lg-4">
            <!-- Info Transaksi -->
            <div class="card shadow mb-3">
                <div class="card-header py-2 bg-gradient-info">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-info-circle"></i> Info Transaksi
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="form-group mb-2">
                        <label class="small mb-1">No. Nota</label>
                        <input type="text" class="form-control form-control-sm bg-light" value="<?= $nota ?>" readonly>
                    </div>
                    <div class="form-group mb-2">
                        <label class="small mb-1">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group mb-2">
                        <label class="small mb-1">Operator</label>
                        <select name="operator_id" id="operator_id" class="form-control">
                            <option value="">-- Pilih Operator --</option>
                            <?php foreach ($operator as $o): ?>
                                <option value="<?= $o->operator_id ?>">
                                    <?= $o->nama_lengkap ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <label class="small mb-1">Member / Tidak</label>
                        <select name="tipe_customer" id="tipe_customer" class="form-control">
                            <option value="non_member" selected>-- Non Member --</option>
                            <option value="member">-- Member --</option>
                        </select>
                    </div>

                    <div class="form-group mb-2" id="form_member" style="display:none;">
                        <label class="small mb-1">Member</label>
                        <select name="id_member" id="id_member" class="form-control">
                            <option value="">-- Pilih Member --</option>
                            <?php foreach ($member as $m): ?>
                                <option value="<?= $m->id_member ?>">
                                    <?= $m->nama_member ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="form-group mb-2" id="form_non_member">
                        <label class="small mb-1">Nama Customer</label>
                        <input type="text" name="nama_customer" id="nama_customer"
                            class="form-control"
                            placeholder="Nama Customer">
                    </div>

                    <!-- Info Member Detail -->
                    <div id="infoMember" class="alert alert-info p-2 small d-none">
                        <strong>Level:</strong> <span id="level"></span><br>
                        <strong>No. HP:</strong> <span id="hp"></span>
                    </div>
                </div>
            </div>

            <!-- Cart -->
            <div class="card shadow mb-3">
                <div class="card-header py-2 bg-gradient-success">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-shopping-cart"></i> Keranjang (<span id="cartCount">0</span>)
                    </h6>
                </div>
                <div class="card-body p-2" id="cartContainer" style="max-height: 300px; overflow-y: auto;">
                    <div class="text-center text-muted py-4" id="emptyCart">
                        <i class="fas fa-shopping-cart fa-3x mb-2"></i>
                        <p class="small">Keranjang masih kosong</p>
                    </div>
                    <div id="cartItems"></div>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="card shadow mb-3">
                <div class="card-header py-2 bg-gradient-warning">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-money-bill-wave"></i> Pembayaran
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div class="form-group mb-2">
                        <label class="small mb-1">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="id_pembayaran" class="form-control form-control-sm" required>
                            <option value="">-- Pilih --</option>
                            <?php foreach($pembayaran as $p): ?>
                                <option value="<?= $p->id_pembayaran ?>"><?= $p->metode_pembayaran ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>

                    <div class="payment-summary">
                        <hr class="my-2">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="font-weight-bold">Total Bayar:</span>
                            <h5 class="text-success mb-0" id="displayTotal">Rp 0</h5>
                        </div>
                    </div>
                    
                    <input type="hidden" id="level_member" value="<?= strtolower(trim($member->level_member ?? '')) ?>">

                    <input type="hidden" id="total" name="total_harga" value="0">
                    <input type="hidden" name="total_bayar" id="bayar" value="0">

                    <div class="d-flex gap-2">
                        <a href="<?= base_url('penjualan') ?>" class="btn btn-secondary btn-sm flex-fill">
                            <i class="fas fa-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm flex-fill" id="btnSubmit" disabled>
                            <i class="fas fa-check"></i> Bayar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>

<!-- Hidden template for cart items -->
<div id="cartItemTemplate" style="display: none;">
    <div class="cart-item mb-2 p-2 border rounded">
        <div class="d-flex justify-content-between align-items-start">
            <div class="flex-grow-1">
                <strong class="item-name small"></strong>
                <div class="small text-muted">
                    <span class="item-price"></span> x <span class="item-qty"></span>
                </div>
                <input type="text" class="form-control form-control-sm mt-1 item-imei" placeholder="IMEI (opsional)">
            </div>
            <div class="ml-2 text-right">
                <div class="font-weight-bold text-primary item-subtotal small"></div>
                <div class="btn-group btn-group-sm mt-1">
                    <button type="button" class="btn btn-outline-secondary btn-decrease">-</button>
                    <button type="button" class="btn btn-outline-secondary btn-increase">+</button>
                    <button type="button" class="btn btn-outline-danger btn-remove">×</button>
                </div>
            </div>
        </div>
        <!-- Hidden inputs untuk submit -->
        <input type="hidden" class="input-id-produk" name="id_produk[]">
        <input type="hidden" class="input-qty" name="qty[]">
        <input type="hidden" class="input-harga" name="harga_jual[]">
        <input type="hidden" class="input-imei" name="imei[]">
        <input type="hidden" class="input-subtotal" name="subtotal[]">
    </div>
</div>



<script>
$(document).on('keyup change', '#diskon', function() {
    $("#bayar").val(parseInt($("#total").val()) - parseInt($(this).val()));
    $("#displayTotal").text("Rp " + (parseInt($("#bayar").val())).toLocaleString('id-ID'));
});
</script>

<script>
$('#id_member').change(function () {
    let id_member = $(this).val();

    if (id_member) {
        $.getJSON("<?= base_url('penjualan/get_member/') ?>" + id_member, function (res) {
            if (res.status) {
                $('#nama_customer')
                    .val(res.data.nama_member)
                    .prop('readonly', true);
            }
        });
    } else {
        $('#nama_customer')
            .val('')
            .prop('readonly', false);
    }
});
</script>

<script>
function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka || 0).toLocaleString('id-ID');
}

function hitungTotal() {
    // Ambil subtotal
    let subtotal = parseInt(document.getElementById('total').value) || 0;
    // Ambil level member
    let level = document.getElementById('level_member')?.value || 'bronze';

    // Persen diskon sesuai level
    let persen = 0;
    switch(level) {
        case 'silver': persen = 2; break;
        case 'gold': persen = 5; break;
        case 'platinum': persen = 10; break;
    }

    // Hitung diskon & total bayar
    let diskon = Math.floor(subtotal * persen / 100);
    let totalBayar = subtotal - diskon;

    // Update tampilan
    document.getElementById('displayDiskon').innerText =
        formatRupiah(diskon) + (persen ? ` (${persen}%)` : '');
    document.getElementById('displayTotal').innerText = formatRupiah(totalBayar);
    document.getElementById('bayar').value = totalBayar;
}

// Panggil pertama kali saat page load
document.addEventListener('DOMContentLoaded', hitungTotal);

</script>

<script>
    document.getElementById('tipe_customer').addEventListener('change', function () {
        let tipe = this.value;

        if (tipe === 'member') {
            document.getElementById('form_member').style.display = 'block';
            document.getElementById('form_non_member').style.display = 'none';
        } else {
            document.getElementById('form_member').style.display = 'none';
            document.getElementById('form_non_member').style.display = 'block';
        }
    });
</script>

