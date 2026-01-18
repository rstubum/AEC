<section class="featured container">
  <h2>Event Pilihan Untuk Anda</h2>

  <div class="event-grid">

    <?php if (!empty($featured_events)): ?>
      <?php foreach ($featured_events as $event): ?>

        <div class="event-card">

          <div class="image-wrapper">
            <img src="<?= base_url('uploads/events/' . $event->banner); ?>"
              alt="<?= $event->title; ?>">
          </div>

          <div class="event-body">
            <h3><?= $event->title; ?></h3>

            <p>
              <?= $event->location; ?> •
              <?= date('d M Y', strtotime($event->event_date)); ?>
            </p>

            <?php if (!empty($event->tickets_left)): ?>
              <span class="urgency-badge">
                🔥 Tersisa <?= $event->tickets_left; ?> tiket
              </span>
            <?php endif; ?>

            <a href="<?= site_url('user/event/detail/' . $event->id); ?>"
              class="btn-primary">
              Lihat Tiket
            </a>
          </div>

        </div>


      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada event aktif.</p>
    <?php endif; ?>

  </div>
</section>