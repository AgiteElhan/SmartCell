<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pembelian</title>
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

<h3>LAPORAN DATA PEMBELIAN</h3>
<p align="center">Periode : <?= $periode; ?></p>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Faktur</th>
            <th>Tanggal</th>
            <th>Supplier</th>
            <th>Nama Produk</th>
            <th>Quantity</th>
            <th>Total Bayar</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach ($pembelian as $p): ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= $p->no_faktur ?></td>
            <td><?= date('d-m-Y', strtotime($p->tanggal)) ?></td>

            <td><?= $p->nama_supplier ?></td>

            <td><?= $p->nama_produk ?></td>
            <td><?= $p->total_qty ?></td>
            <td>Rp <?= number_format($p->total_pembelian) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
