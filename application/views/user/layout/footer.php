<footer class="footer">
  <div class="container footer-grid">

    <!-- BRAND -->
    <div class="footer-brand">
      <h3>Festival Event</h3>
      <p>Platform resmi penjualan tiket event, konser, dan olahraga dengan sistem aman & terpercaya.</p>
    </div>

    <!-- NAVIGATION -->
    <div class="footer-links">
      <h4>Platform</h4>
      <a href="#">Event</a>
      <a href="#">Tentang Kami</a>
      <a href="#">Bantuan</a>
      <a href="#">Syarat & Ketentuan</a>
    </div>

    <!-- TRUST & PARTNERS -->
    <div class="footer-trust">
      <h4>Didukung Oleh</h4>

      <div class="brand-logos">
        <img src="<?= base_url('assets/img/brands/google.svg'); ?>" alt="Google">
        <img src="<?= base_url('assets/img/brands/midtrans.svg'); ?>" alt="Midtrans">
        <img src="<?= base_url('assets/img/brands/visa.svg'); ?>" alt="Visa">
        <img src="<?= base_url('assets/img/brands/mastercard.svg'); ?>" alt="Mastercard">
      </div>
    </div>

  </div>

  <!-- BOTTOM -->
  <div class="footer-bottom">
    <small>© <?= date('Y'); ?> Festival Event. All rights reserved.</small>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const toggleBtn = document.getElementById('themeToggle');
  const body = document.body;

  // load theme
  const savedTheme = localStorage.getItem('theme') || 'dark';
  body.setAttribute('data-theme', savedTheme);
  toggleBtn.innerText = savedTheme === 'dark' ? '🌙' : '☀️';

  toggleBtn.addEventListener('click', () => {
    const current = body.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';

    body.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
    toggleBtn.innerText = next === 'dark' ? '🌙' : '☀️';
  });

  if (!localStorage.getItem('theme')) {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    body.setAttribute('data-theme', prefersDark ? 'dark' : 'light');
  }
</script>


</body>

</html>