<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Pembelian</title>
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
    <h3>Bukti Transaksi Pembelian</h3>
    <small>No Faktur: <strong><?= $header->no_faktur; ?></strong></small>
</div>

<table>
   <tr>
        <td>Tanggal Pembelian</td>
        <td>: <?= date('d-m-Y', strtotime($header->tanggal)); ?></td>
    </tr>
    <tr>
        <td>Nama Produk</td>
        <td>: <?= $header->nama_produk ?: '-'; ?></td>
    </tr>
    <tr>
        <td>Total Bayar</td>
        <td>:Rp <?= number_format($header->subtotal,0,',','.' ?: '-') ; ?></td>
    </tr>
</table>

<br>

<table class="border">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga Beli</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($detail as $d): ?>
        <tr>
            <td><?= $d->nama_produk; ?></td>
            <td><?= $d->qty; ?></td>
            <td>Rp <?= number_format($d->harga_beli,0,',','.'); ?></td>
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
