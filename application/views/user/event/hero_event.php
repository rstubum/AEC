<section class="event-hero">
  <div class="event-hero-image">
    <img src="<?= base_url('uploads/events/'.$event->banner); ?>" 
         alt="<?= $event->title; ?>">
  </div>

  <div class="hero-content">
    <h1><?= $event->title; ?></h1>
    <p>
      📍 <?= $event->location; ?> •
      📅 <?= date('d M Y', strtotime($event->event_date)); ?>
    </p>
  </div>
</section>
