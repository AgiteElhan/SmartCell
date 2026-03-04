<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Penjualan</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 2mm;
        }

        body {
            font-family: monospace;
            font-size: 10px;
            margin: 0;
            padding: 2px;
        }

        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 1px 0;
            vertical-align: top;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }
    </style>
</head>
<body>

<!-- ================= HEADER TOKO ================= -->
<div class="center bold">
    SMARTCELL
</div>

<div class="center">
    Jl. Jendral Soedirman<br>
</div>

<div class="line"></div>

<!-- ================= HEADER TRANSAKSI ================= -->
<table>
    <tr>
        <td>No Trans</td>
        <td class="right"><?= $penjualan->no_nota ?></td>
    </tr>
    <tr>
        <td>Tanggal</td>
        <td class="right"><?= date('d/m/Y H:i', strtotime($penjualan->tanggal)) ?></td>
    </tr>
    <tr>
        <td>Operator</td>
        <td class="right"><?= $penjualan->nama_lengkap ?></td>
    </tr>
    <tr>
        <td>Customer</td>
        <td class="right">
            <?= $penjualan->nama_member ?: ($penjualan->nama_customer ?: 'Umum') ?>
        </td>
    </tr>
</table>

<div class="line"></div>

<!-- ================= DETAIL PRODUK ================= -->
<table>
    <?php foreach ($detail as $d): ?>
        <tr>
            <td colspan="2" class="bold"><?= $d->nama_produk ?></td>
        </tr>
        <tr>
            <td><?= $d->qty ?> x <?= number_format($d->harga_jual, 0, ',', '.') ?></td>
            <td class="right"><?= number_format($d->subtotal, 0, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<div class="line"></div>

<!-- ================= TOTAL ================= -->
    <table>
        <tr>
            <td>Total</td>
            <td class="right"><?= number_format($penjualan->total_harga, 0, ',', '.') ?></td>
        </tr>

        <?php if ($penjualan->diskon_member > 0): ?>
        <tr>
            <td>Diskon</td>
            <td class="right">-<?= number_format($penjualan->diskon_member, 0, ',', '.') ?></td>
        </tr>
        <?php endif; ?>

        <tr class="bold">
            <td>Bayar (<?= $penjualan->metode_pembayaran ?>)</td>
            <td class="right"><?= number_format($penjualan->total_bayar, 0, ',', '.') ?></td>
        </tr>
    </table>

<div class="line"></div>

<!-- ================= FOOTER ================= -->
<div class="center">
    TERIMA KASIH<br>
    SELAMAT BERBELANJA KEMBALI
</div>

</body>
</html>
