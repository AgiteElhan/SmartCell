<table class="table table-bordered table-hover" width="100%" cellspacing="0">
    <thead class="bg-gradient-primary text-white">
        <tr>
            <th class="text-center" style="width: 5%">No</th>
            <th class="text-center" style="width: 12%">Kode Produk</th>
            <th>Nama Produk</th>
            <th class="text-center" style="width: 15%">Merek</th>
            <th class="text-center" style="width: 8%">Stok</th>
            <th class="text-center" style="width: 15%">Status Stok</th>
        </tr>
    </thead>
    <tbody>

        <?php if (!empty($record)): ?>
            <?php $no = 1; foreach ($record as $p): ?>

                <?php
                    // SIMULASI STOK (boleh sementara)
                    $stok = rand(0, 100);

                    if ($stok == 0) {
                        $status = 'Stok Habis';
                        $badge  = 'badge-danger';
                    } elseif ($stok < 15) {
                        $status = 'Stok Menipis';
                        $badge  = 'badge-warning';
                    } elseif ($stok > 50) {
                        $status = 'Stok Banyak';
                        $badge  = 'badge-success';
                    } else {
                        $status = 'Stok Aman';
                        $badge  = 'badge-info';
                    }
                ?>

                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><strong><?= $p->kode_produk ?></strong></td>
                    <td><?= $p->nama_produk ?></td>
                    <td class="text-center"><?= $p->merek ?></td>
                    <td class="text-center">
                        <span class="badge badge-secondary"><?= $stok ?></span>
                    </td>
                    <td class="text-center">
                        <span class="badge <?= $badge ?>">
                            <?= $status ?>
                        </span>
                    </td>
                </tr>

            <?php endforeach ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Data tidak ditemukan
                </td>
            </tr>
        <?php endif ?>

    </tbody>
</table>
