<section class="ticket-section">
  <h3>Pilih Tiket</h3>

  <?php if (!empty($tickets)): ?>
    <?php foreach ($tickets as $ticket): ?>
      <div class="ticket-row">
        <div>
          <strong><?= $ticket->name; ?></strong>
          <p>Stok: <?= $ticket->stock; ?></p>
        </div>

        <div>
          <span>
            Rp <?= number_format($ticket->price, 0, ',', '.'); ?>
          </span>
          <a href="<?= site_url('checkout/pay/' . (int)$ticket->id); ?>" class="btn btn-primary">Beli</a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p>Tiket belum tersedia.</p>
  <?php endif; ?>
</section>
