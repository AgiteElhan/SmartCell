<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa-solid fa-shopping-cart"></i> Retur Pembelian
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('retur') ?>">Retur</a></li>
                <li class="breadcrumb-item active">Form Retur Pembelian</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">Form Retur Pembelian</h6>
                </div>
                <div class="card-body">
                    <form method="post" action="<?= base_url('retur/save') ?>" enctype="multipart/form-data" id="formRetur">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label>Tanggal Retur <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label>No Faktur Pembelian <span class="text-danger">*</span></label>
                                <select name="id_pembelian" id="id_pembelian" class="form-control" required>
                                    <option value="">-- Pilih No Faktur --</option>
                                    <?php foreach ($pembelian as $p): ?>
                                        <option value="<?= $p->id_pembelian ?>">
                                            <?= $p->no_faktur ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <h6 class="mb-3"><i class="fa-solid fa-box"></i> Detail Barang yang Diretur</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tableRetur">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th>Qty Asli</th>
                                        <th>Harga Beli</th>
                                        <th>Qty Retur</th>
                                        <th>Alasan Retur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Baris akan diisi otomatis via JS -->
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group mt-4">
                            <label>Bukti Kerusakan (Foto)</label>
                            <input type="file" class="form-control-file" name="bukti_kerusakan" accept="image/*">
                            <small class="text-muted">Maks 2MB, format jpg/png/gif</small>
                            <div id="preview_image" class="mt-2"></div>
                        </div>

                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3"></textarea>
                        </div>

                        <div class="mt-4">
                            <button type="submit" name="submit" class="btn btn-primary">
                                <i class="fa-solid fa-save"></i> Simpan Retur
                            </button>
                            <a href="<?= base_url('retur') ?>" class="btn btn-secondary">Batal</a>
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
    $('#id_pembelian').change(function() {
        let id = $(this).val();
        if (id === '') {
            $('#tableRetur tbody').empty();
            return;
        }

        $.ajax({
            url: '<?= base_url("retur/get_detail") ?>',
            type: 'POST',
            data: { id_pembelian: id },
            dataType: 'json',
            success: function(data) {
                let html = '';
                $.each(data, function(i, item) {
                    html += `<tr>
                        <td>
                            <input type="hidden" name="id_detail_pembelian[]" value="${item.id_detail_pembelian}">
                            <input type="text" name="nama_produk[]" class="form-control" value="${item.nama_produk}" readonly>
                        </td>
                        <td><input type="number" class="form-control" value="${item.qty}" readonly></td>
                        <td><input type="number" name="harga_beli[]" class="form-control" value="${item.harga_beli}" readonly></td>
                        <td><input type="number" name="qty_retur[]" class="form-control" min="1" max="${item.qty}" required></td>
                        <td><input type="text" name="alasan[]" class="form-control" required></td>
                    </tr>`;
                });
                $('#tableRetur tbody').html(html);
            }
        });
    });

    // Preview gambar bukti
    $('input[name="bukti_kerusakan"]').change(function(e) {
        let file = e.target.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#preview_image').html('<img src="'+e.target.result+'" class="img-thumbnail" style="max-height:200px;">');
            }
            reader.readAsDataURL(file);
        }
    });
});
</script>