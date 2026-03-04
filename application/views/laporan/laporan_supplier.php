<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Supplier</title>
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

<h3>LAPORAN DATA SUPPLIER</h3>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Supplier</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($supplier as $s): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= $s->nama_supplier ?></td>
            <td><?= $s->no_hp ?: '-' ?></td>
            <td><?= $s->alamat ?: '-' ?></td>
            <td><?= $s->email ?: '-' ?></td>
            <td><?= $s->keterangan ?: '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
