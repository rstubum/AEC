<?php $hero = !empty($featured_events) ? $featured_events[0] : null; ?>

<section class="hero">
  <div class="hero-overlay"></div>

  <div class="hero-content container hero-grid">
    <div class="hero-text">
      <h1><?= $hero ? $hero->title : 'Rasakan Energi Event Terbesar 2026'; ?></h1>

      <p>
  <?= !empty($hero)
    ? date('d M Y', strtotime($hero->event_date)) . ' • ' . $hero->location
    : 'Tiket Resmi • Aman & Terpercaya'; ?>
</p>


      <a href="#search" class="btn-primary">
        Cari & Beli Tiket
      </a>
    </div>

    <div class="hero-visual">
      <img src="<?= $hero && $hero->banner 
        ? base_url('uploads/events/'.$hero->banner)
        : base_url('assets/img/hero/crowd.png'); ?>">
    </div>
  </div>
</section>
