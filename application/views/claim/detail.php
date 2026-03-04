<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-center">
            <h4><i class="fa-solid fa-receipt"></i> Detail Claim Garansi</h4>
            <small>No Nota: <strong><?= $record->no_nota; ?></strong></small>
        </div>

        <div class="card-body">
            <table class="table table-sm">
                <tr>
                    <td>Nama Customer</td>
                    <td>: <?= $record->nama_customer; ?></td>
                </tr>
                <tr>
                    <td>Tanggal Claim</td>
                    <td>: <?= date('d-m-Y', strtotime($record->tanggal_claim)); ?></td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>: <span class="badge badge-info"><?= $record->status; ?></span></td>
                </tr>
                <tr>
                    <td>Keterangan</td>
                    <td>: <?= $record->keterangan ?: '-'; ?></td>
                </tr>
            </table>

            <hr>

            <h6>Detail Produk</h6>
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Keluhan</th>
                        <th>Ganti Unit</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= $record->nama_produk; ?></td>
                        <td><?= $record->keluhan; ?></td>
                        <td><?= $record->ganti_unit; ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer text-center">
            <a href="<?= base_url('claim'); ?>" class="btn btn-secondary btn-sm">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <a href="<?= base_url('claim/pdf/'.$record->id_claim); ?>"
            target="_blank"
            class="btn btn-danger btn-sm">
                <i class="fa-solid fa-file-pdf"></i> Cetak PDF
            </a>
            </div>
    </div>
</div>
