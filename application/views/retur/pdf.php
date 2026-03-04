<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Retur Pembelian</title>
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
    <h3>Bukti Retur Pembelian</h3>
    <small>No Faktur: <strong><?= $header->no_faktur; ?></strong></small>
</div>

<table>
    <tr>
        <td>Tanggal Retur</td>
        <td>: <?= date('d-m-Y', strtotime($header->tanggal_retur)); ?></td>
    </tr>
    <tr>
        <td>Keterangan</td>
        <td>: <?= $header->keterangan ?: '-'; ?></td>
    </tr>

</table>

<br>

<table class="border">
    <thead>
        <tr class="center">
            <th>Produk</th>
            <th>Qty Retur</th>
            <th>Harga</th>
            <th>Alasan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($detail as $r): ?>
                    <tr>
                        <td><?= $r->nama_produk; ?></td>
                        <td><?= $r->qty_retur; ?></td>
                        <td>Rp <?= number_format($r->harga_beli,0,',','.'); ?></td>
                        <td><?= $r->alasan; ?></td>
                    </tr>
                    <?php endforeach; ?>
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
