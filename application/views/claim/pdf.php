<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Claim Garansi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .title { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 6px; }
        .border td, .border th {
            border: 1px solid #000;
        }
        .right { text-align: right; }
        .center { text-align: center; }
    </style>
</head>
<body>

<div class="title">
    <h3>STRUK CLAIM GARANSI</h3>
    <small>No Nota: <strong><?= $record->no_nota; ?></strong></small>
</div>

<table>
    <tr>
        <td width="30%">Nama Customer</td>
        <td>: <?= $record->nama_customer; ?></td>
    </tr>
    <tr>
        <td>Tanggal Claim</td>
        <td>: <?= date('d-m-Y', strtotime($record->tanggal_claim)); ?></td>
    </tr>
    <tr>
        <td>Status</td>
        <td>: <?= $record->status; ?></td>
    </tr>
    <tr>
        <td>Keterangan</td>
        <td>: <?= $record->keterangan ?: '-'; ?></td>
    </tr>
</table>

<br>

<table class="border">
    <thead>
        <tr class="center">
            <th>Produk</th>
            <th>Keluhan</th>
            <th>Ganti Unit</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?= $record->nama_produk; ?></td>
            <td><?= $record->keluhan; ?></td>
            <td class="center"><?= $record->ganti_unit; ?></td>
        </tr>
    </tbody>
</table>

<br>

<table>
    <tr>
        <td width="60%"></td>
        <td class="center">
            <small>Dicetak pada:</small><br>
            <?= date('d-m-Y H:i'); ?>
        </td>
    </tr>
</table>

</body>
</html>
