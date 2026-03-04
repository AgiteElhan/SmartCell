<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Retur Pembelian</title>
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

<h3>LAPORAN DATA RETUR PEMBELIAN</h3>
<p align="center">Periode : <?= $periode; ?></p>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal Retur</th>
            <th>Nomor Pembelian</th>
            <th>Nama Produk</th>
            <th>Quantity Retur</th>
            <th>Keterangan</th>
            <th>Alasan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach ($retur as $r): ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td>
                <i class="far fa-calendar-alt text-primary"></i>
                <?= date('d/m/Y', strtotime($r['tanggal_retur'])); ?>
            </td>
            <td>
                <?= $r['no_faktur']; ?>
            </td>
            <td class="font-weight-bold text-gray-800"><?= $r['nama_produk']; ?></td>
            <td class="font-weight-bold text-gray-800"><?= $r['qty_retur']; ?></td>

            <td>
                <small class="text-muted"><?= $r['keterangan']; ?></small>
            </td>
            <td><?= $r['alasan']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
