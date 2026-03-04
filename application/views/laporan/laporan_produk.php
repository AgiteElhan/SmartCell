<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk</title>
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

<h3>LAPORAN DATA PRODUK</h3>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Produk</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Merek / Tipe</th>
            <th>Stok</th>
            <th>Harga Jual</th>
            <th>Garansi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($produk as $p): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= $p->kode_produk ?></td>
            <td><?= $p->nama_produk ?></td>
            <td><?= $p->nama_kategori ?></td>
            <td><?= $p->merek ?> / <?= $p->tipe ?></td>
            <td>
                <span class="badge badge-<?= $p->stok > 0 ? 'success' : 'danger' ?>">
                    <?= $p->stok ?>
                </span>
            </td>
            <td>Rp <?= number_format($p->harga_jual,0,',','.') ?></td>
            <td><?= $p->garansi_toko ?> / <?= $p->garansi_resmi ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
