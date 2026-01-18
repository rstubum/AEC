  
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="<?= site_url('admin/dashboard') ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-music"></i>
        </div>
        <div class="sidebar-brand-text mx-2">
            Festival Admin
        </div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/dashboard') ?>">
            <i class="fas fa-fw fa-chart-line"></i>
            <span>Dashboard</span>
        </a>
    </li>

<li class="nav-item">
    <a class="nav-link" href="<?= site_url('admin/report') ?>">
        <i class="fas fa-file-invoice-dollar"></i>
        <span>Laporan Transaksi</span>
    </a>
</li>

<a href="<?= site_url('admin/report/pdf') ?>" 
   class="btn btn-danger mb-3">
    <i class="fas fa-file-pdf"></i> Export PDF
</a>




    <hr class="sidebar-divider">

    <!-- EVENT -->
    <div class="sidebar-heading">
        Event Management
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/event') ?>">
            <i class="fas fa-calendar-alt"></i>
            <span>Event</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/category') ?>">
            <i class="fas fa-tags"></i>
            <span>Kategori Event</span>
        </a>
    </li>

    <!-- TICKET -->
    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Ticketing
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/ticket') ?>">
            <i class="fas fa-ticket-alt"></i>
            <span>Tiket</span>
        </a>
    </li>


    <li class="nav-item">
        <a class="nav-link" href="<?= site_url('admin/payment') ?>">
            <i class="fas fa-money-check-alt"></i>
            <span>Pembayaran</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- ACCOUNT -->
    <div class="sidebar-heading">
        Account
    </div>

    <li class="nav-item">
        <a class="nav-link" data-toggle="modal" data-target="#logoutModal" href="#">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggle -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
