<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-center">
            <h4><i class="fa-solid fa-shopping-cart"></i> Detail Penjualan</h4>
            <small>No Nota: <strong><?= $penjualan->no_nota; ?></strong></small>
        </div>

        <div class="card-body">
            <table class="table table-sm">
                <tr>
                    <td>Tanggal Penjualan</td>
                    <td>: <?= date('d-m-Y', strtotime($penjualan->tanggal)); ?></td>
                </tr>
                <tr>
                    <td>Nama Operator</td>
                    <td>: <?= $penjualan->nama_lengkap ?: '-'; ?></td>
                </tr>
                <tr>
                    <td>Nama Customer</td>
                    <td>: <?= $penjualan->nama_member ?: ($penjualan->nama_customer ?: 'Umum') ?></td>
                </tr>
                <tr>
                    <td>Nama Produk</td>
                    <td>: <?= $penjualan->nama_produk ?: '-'; ?></td>
                </tr>
                <tr>
                    <td>Total Bayar</td>
                    <td>: Rp <?= number_format($penjualan->total_bayar,0,',','.' ?: '-') ; ?></td>
                </tr>
                <tr>
                    <td>Metode Pembayaran</td>
                    <td>: <?= $penjualan->metode_pembayaran ?: '-'; ?></td>
                </tr>
            </table>

            <hr>

            <h6>Detail Produk</h6>
            <table class="table table-bordered table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detail as $d): ?>
                    <tr>
                        <td><?= $d->nama_produk; ?></td>
                        <td><?= $d->qty; ?></td>
                        <td class="text-end">Rp <?= number_format($d->harga_jual,0,',','.'); ?></td>
                        <td class="text-end">
                            <?php 
                                $subtotal = ($d->harga_jual * $d->qty);
                                echo 'Rp ' . number_format($subtotal,0,',','.');
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <!-- Total Harga -->
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                        <td class="text-end"><strong>Rp <?= number_format($penjualan->total_harga, 0, ',', '.') ?></strong></td>
                    </tr>

                    <!-- Diskon Member, jika ada -->
                    <?php if ($penjualan->diskon_member > 0): ?>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Diskon Member</strong></td>
                        <td class="text-end"><strong>- Rp <?= number_format($penjualan->diskon_member, 0, ',', '.') ?></strong></td>
                    </tr>
                    <?php endif; ?>

                    <!-- Total Bayar -->
                    <tr class="table-secondary">
                        <td colspan="3" class="text-end"><strong>Bayar (<?= $penjualan->metode_pembayaran ?>)</strong></td>
                        <td class="text-end"><strong>Rp <?= number_format($penjualan->total_bayar, 0, ',', '.') ?></strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer text-center">
            <a href="<?= base_url('penjualan'); ?>" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <a href="<?= base_url('penjualan/store/'.$penjualan->id_penjualan); ?>"
               target="_blank"
               class="btn btn-primary btn-sm">
                <i class="fa-solid fa-money-bill"></i> Bayar
            </a>
        </div>
    </div>
</div>
