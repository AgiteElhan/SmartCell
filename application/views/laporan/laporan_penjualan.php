<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Penjualan</title>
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

<h3>LAPORAN DATA PENJUALAN</h3>
<p align="center">Periode : <?= $periode; ?></p>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Operator</th>
            <th>Nomor Nota</th>
            <th>Tanggal</th>
            <th>Nama Customer</th>
            <th>Nama Produk</th>
            <th>Quantity</th>
            <th>Total Bayar</th>
            <th>Metode Pembayaran</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach ($penjualan as $p): ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= $p->nama_lengkap ?></td>
            <td><?= $p->no_nota ?></td>
            <td><?= date('d-m-Y', strtotime($p->tanggal)) ?></td>
            <td><?= $p->nama_member ?: ($p->nama_customer ?: 'Umum') ?></td>
            <td><?= $p->nama_produk ?></td>
            <td><?= $p->qty ?></td>
            <td>Rp <?= number_format($p->subtotal) ?></td>
            <td><?= $p->metode_pembayaran ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
