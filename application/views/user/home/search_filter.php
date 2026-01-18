<section id="search" class="search-bar container">
  <form action="<?= site_url('event'); ?>" method="get" class="search-form">

    <input
      type="text"
      name="q"
      placeholder="Cari event, artis, atau venue">

    <select name="city">
      <option value="">Semua Kota</option>
      <?php foreach ($cities as $c): ?>
        <option value="<?= $c->location; ?>">
          <?= $c->location; ?>
        </option>

      <?php endforeach; ?>
    </select>

    <input type="date" name="date">

    <button type="submit">Cari</button>

  </form>
</section>