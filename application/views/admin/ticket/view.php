<h3>TIKET MASUK FESTIVAL</h3>

<p>Kode Tiket: <b><?= $order->ticket_code ?></b></p>

<img src="<?= site_url('ticket/qrcode/'.$order->ticket_code) ?>" width="200">

<p>Status: <?= $order->is_used ? 'SUDAH DIPAKAI' : 'VALID' ?></p>

<img src="<?= site_url('ticket/qrcode/'.$order->ticket_code) ?>" width="200">
