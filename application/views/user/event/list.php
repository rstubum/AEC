<div class="container event-list">

 <div class="event-list-header event-header-hero">
  <h1><?= $title ?></h1>
  <p>Temukan konser, festival, dan event terbaik di kota Anda</p>
</div>


  <div class="event-grid">

<?php if (!empty($events)): ?>
    <?php foreach ($events as $event): ?>
        <div class="event-card">
  <div class="event-image">
    <img src="<?= base_url('assets/img/events/default.jpg'); ?>" alt="<?= $event->title ?>">
    <span class="event-tag">LIVE</span>
  </div>

  <div class="event-content">
    <h3><?= $event->title; ?></h3>

    <div class="event-meta">
      📍 <?= $event->location; ?><br>
      📅 <?= date('d M Y', strtotime($event->event_date)); ?>
    </div>

    <a href="<?= base_url('events/'.$event->id); ?>" class="btn-primary">
      Lihat Tiket
    </a>
  </div>
</div>

    <?php endforeach; ?>
<?php else: ?>
    <p class="empty-state">Belum ada event tersedia.</p>
<?php endif; ?>


  </div>

</div>
