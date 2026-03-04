<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-center">
            <h4><i class="fa-solid fa-receipt"></i> Detail Retur Penjualan</h4>
            <small>No Faktur: <strong><?= $retur->no_faktur; ?></strong></small>
        </div>

        <div class="card-body">
            <table class="table table-sm">
                <tr>
                    <td>Tanggal Retur</td>
                    <td>: <?= date('d-m-Y', strtotime($retur->tanggal_retur)); ?></td>
                </tr>
                <tr>
                    <td>Nama Produk</td>
                    <td>: <?= $retur->nama_produk ?: '-'; ?></td>
                </tr>
                <tr>
                    <td>Keterangan</td>
                    <td>: <?= $retur->keterangan ?: '-'; ?></td>
                </tr>
                <tr>
                    <td>Bukti Kerusakan</td>
                    <td>:
                        <?php if (!empty($retur->bukti_kerusakan)): ?>
                            <img
                                src="<?= base_url('assets/images/retur/'.$retur->bukti_kerusakan); ?>"
                                class="img-thumbnail"
                                style="max-width: 200px; max-height: 200px;"
                                alt="Bukti Kerusakan">
                        <?php else: ?>
                            <span class="badge badge-secondary">Tidak ada</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

            <hr>

            <h6>Detail Produk</h6>
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty Retur</th>
                        <th>Harga</th>
                        <th>Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail as $d): ?>
                    <tr>
                        <td><?= $d->nama_produk; ?></td>
                        <td><?= $d->qty_retur; ?></td>
                        <td>Rp <?= number_format($d->harga_beli,0,',','.'); ?></td>
                        <td><?= $d->alasan; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>

        <div class="card-footer text-center">
            <a href="<?= base_url('retur'); ?>" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <a href="<?= base_url('retur/pdf/'.$retur->id_retur); ?>"
               target="_blank"
               class="btn btn-danger btn-sm">
                <i class="fa-solid fa-file-pdf"></i> Cetak PDF
            </a>
        </div>
    </div>
</div>
