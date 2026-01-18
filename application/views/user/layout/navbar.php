<nav class="navbar">
    <div class="container">

        <!-- LOGO -->
        <a href="<?= base_url('user/home'); ?>" class="logo">
            <img src="<?= base_url('assets/img/events/logo.png'); ?>" alt="Logo">
        </a>

        <!-- MENU -->
        <ul class="nav-menu">
            <li><a href="<?= base_url('user/event'); ?>">Event</a></li>
            <li><a href="#">Jadwal</a></li>
            <li><a href="#">Venue</a></li>
        </ul>

        <!-- ACTION -->
        <div class="nav-action">
  <?php if ($this->session->userdata('user')): 
    $user = $this->session->userdata('user');
  ?>
    <div class="user-menu">
      <button class="user-btn" onclick="toggleUserMenu()">
        <img src="<?= $user['avatar'] ?? base_url('assets/img/avatar/default.png'); ?>" alt="User">
        <span><?= $user['name']; ?></span>
        <i>▾</i>
      </button>

      <div class="user-dropdown" id="userDropdown">
        <a href="<?= base_url('user/account'); ?>">Akun Saya</a>
        <a href="<?= base_url('user/orders'); ?>">Pesanan Saya</a>
        <hr>
        <a href="<?= base_url('logout'); ?>" class="logout">Logout</a>
      </div>
    </div>
  <?php else: ?>
    <a href="<?= base_url('auth'); ?>" class="btn-google">
      <img src="<?= base_url('assets/images/icons/google.svg'); ?>" alt="Google">
      Login
    </a>
  <?php endif; ?>
</div>


        <!-- MOBILE TOGGLE -->
        <div class="hamburger" onclick="toggleMenu()">
            ☰
        </div>

    </div>
</nav>

<script>
function toggleUserMenu() {
  const menu = document.getElementById('userDropdown');
  menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function(e) {
  const userMenu = document.querySelector('.user-menu');
  if (userMenu && !userMenu.contains(e.target)) {
    const dropdown = document.getElementById('userDropdown');
    if (dropdown) dropdown.style.display = 'none';
  }
});
</script>
