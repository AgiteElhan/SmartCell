<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Stok Produk</title>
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

<h3>LAPORAN DATA STOK PRODUK</h3>
<p align="center">Periode : <?= $periode; ?></p>

<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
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
        <?php $no = 1; foreach ($produk as $p): ?>

            <?php
                $stok = rand(0, 100);

                // STATUS STOK
                if ($stok == 0) {
                    $status = 'Stok Habis';
                } elseif ($stok < 15) {
                    $status = 'Stok Menipis';
                } elseif ($stok > 50) {
                    $status = 'Stok Banyak';
                } else {
                    $status = 'Stok Aman';
                }
            ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center"><strong><?= $p->kode_produk ?></strong></td>
                <td><?= $p->nama_produk ?></td>
                <td class="text-center"><?= $p->merek ?></td>
                <td class="text-center">
                    <?= $stok ?>
                </td>
                <td class="text-center">
                    <?= $status ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
