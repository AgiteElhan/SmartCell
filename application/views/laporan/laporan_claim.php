<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Claim Garansi</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
        }

        h3 {
            text-align: center;
            margin-bottom: 5px;
        }

        .tanggal {
            text-align: center;
            font-size: 10px;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 4px;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        td {
            vertical-align: top;
        }

        .center { text-align: center; }
        .right { text-align: right; }
    </style>
</head>
<body>

<h3>LAPORAN DATA CLAIM GARANSI</h3>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal Claim Garansi</th>
            <th>Nomor Nota</th>
            <th>Nama Produk</th>
            <th>Nama Customer</th>
            <th>Keluhan</th>
            <th>Keterangan</th>
            <th>Status</th>
            <th>Ganti Unit/Tidak</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($claim as $c): ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= !empty($c->tanggal_claim) ? date('d-m-Y', strtotime($c->tanggal_claim)) : '-' ?></td>
            <td><?= !empty($c->no_nota) ? ucwords($c->no_nota) : '-' ?></td>
            <td><?= !empty($c->nama_produk) ? ucwords($c->nama_produk) : '-' ?></td>
            <td><?= !empty($c->nama_customer) ? ucwords($c->nama_customer) : '-' ?></td>
            <td><?= !empty($c->keluhan) ? $c->keluhan : '-' ?></td>
            <td><?= !empty($c->keterangan) ? $c->keterangan : '-' ?></td>
            <td>
                <span class="badge badge-<?= 
                    ($c->status == 'Pending') ? 'warning' : 
                    (($c->status == 'Selesai') ? 'success' : 'info') 
                ?>">
                    <?= !empty($c->status) ? $c->status : '-' ?>
                </span>
            </td>
            <td><?= isset($c->ganti_unit) ? ($c->ganti_unit == 1 ? 'Ya' : 'Tidak') : '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>

</table>

</body>
</html>
