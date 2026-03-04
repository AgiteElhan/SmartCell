<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Operator</title>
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

<h3>LAPORAN DATA OPERATOR</h3>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Operator</th>
            <th>Username</th>
            <th>Tanggal Login</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($operator as $o): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= $o->nama_lengkap ?></td>
            <td><?= $o->username ?></td>
            <td><?= $o->last_login ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
