<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-center">
            <h4><i class="fa-solid fa-shopping-cart"></i> Detail Pembelian</h4>
            <small>No Faktur: <strong><?= $header->no_faktur; ?></strong></small>
        </div>

        <div class="card-body">
            <table class="table table-sm">
                <tr>
                    <td>Tanggal Pembelian</td>
                    <td>: <?= date('d-m-Y', strtotime($header->tanggal)); ?></td>
                </tr>
                <tr>
                    <td>Nama Produk</td>
                    <td>: <?= $header->nama_produk ?: '-'; ?></td>
                </tr>
                <tr>
                    <td>Total Bayar</td>
                    <td>: Rp <?= number_format($header->subtotal,0,',','.' ?: '-') ; ?></td>
                </tr>
            </table>

            <hr>

            <h6>Detail Produk</h6>
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga Beli</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail as $d): ?>
                    <tr>
                        <td><?= $d->nama_produk; ?></td>
                        <td><?= $d->qty; ?></td>
                        <td>Rp <?= number_format($d->harga_beli,0,',','.'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>

        <div class="card-footer text-center">
            <a href="<?= base_url('pembelian'); ?>" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <a href="<?= base_url('pembelian/pdf/'.$header->id_pembelian); ?>"
               target="_blank"
               class="btn btn-danger btn-sm">
                <i class="fa-solid fa-file-pdf"></i> Cetak PDF
            </a>
        </div>
    </div>
</div>
