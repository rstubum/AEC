<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #eee; }
    </style>
</head>
<body>

<h3 style="text-align:center;">LAPORAN ORDER</h3>

<table>
    <tr>
        <th>No</th>
        <th>Kode Order</th>
        <th>Total</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr>

    <?php if (!empty($orders)) : ?>
        <?php foreach ($orders as $i => $o): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $o->order_code ?></td>
            <td>Rp <?= number_format($o->total_price,0,',','.') ?></td>
            <td><?= strtoupper($o->status) ?></td>
            <td><?= date('d-m-Y H:i', strtotime($o->created_at)) ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else : ?>
        <tr>
            <td colspan="5" style="text-align:center;">Data tidak ada</td>
        </tr>
    <?php endif; ?>

</table>

<p style="margin-top:30px;">
Dicetak pada: <?= date('d-m-Y H:i') ?>
</p>

</body>
</html>
