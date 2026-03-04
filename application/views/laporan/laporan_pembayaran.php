<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Metode Pembayaran</title>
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

<h3>LAPORAN DATA METODE PEMBAYARAN</h3>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Metode Pembayaran</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($pembayaran as $p): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= $p->metode_pembayaran ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
