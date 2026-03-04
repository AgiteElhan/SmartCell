<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Member</title>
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

<h3>LAPORAN DATA MEMBER</h3>
<div class="tanggal">
    Dicetak tanggal: <?= date('d-m-Y H:i') ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Member</th>
            <th>Nama Member</th>
            <th>JK</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Level</th>
            <th>Total Poin</th>
            <th>Total Belanja</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($member as $m): ?>
        <tr>
            <td class="center"><?= $no++ ?></td>
            <td><?= $m->kode_member ?></td>
            <td><?= $m->nama_member ?></td>
            <td class="center"><?= $m->jenis_kelamin ?: '-' ?></td>
            <td><?= $m->no_hp ?: '-' ?></td>
            <td><?= $m->alamat ?: '-' ?></td>
            <td class="center"><?= $m->level_member ?></td>
            <td class="right"><?= number_format($m->total_poin) ?></td>
            <td class="right">Rp <?= number_format($m->total_belanja, 0, ',', '.') ?></td>
            <td class="center">
                <?= $m->status_member == 1 ? 'Aktif' : 'Nonaktif' ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
