<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?? 'Profile Admin'; ?></h1>

    <div class="row">

        <!-- PROFILE CARD -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <img src="<?= base_url('assets/img/undraw_profile.svg'); ?>"
                         class="img-profile rounded-circle mb-3"
                         width="120">

                    <h5 class="font-weight-bold">
                        <?= htmlspecialchars($user->username); ?>
                    </h5>

                    <p class="text-muted mb-1">
                        <?= htmlspecialchars($user->email); ?>
                    </p>

                    <span class="badge badge-primary">
                        <?= strtoupper($user->group_name ?? 'ADMIN'); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- DETAIL PROFILE -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Informasi Akun
                    </h6>
                </div>

                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Username</th>
                            <td><?= htmlspecialchars($user->username); ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?= htmlspecialchars($user->email); ?></td>
                        </tr>
                        <tr>
                            <th>Nama Depan</th>
                            <td><?= htmlspecialchars($user->first_name); ?></td>
                        </tr>
                        <tr>
                            <th>Nama Belakang</th>
                            <td><?= htmlspecialchars($user->last_name); ?></td>
                        </tr>
                        <tr>
                            <th>Terdaftar Sejak</th>
                            <td><?= date('d M Y', $user->created_on); ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php if ($user->active): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <a href="<?= site_url('admin/dashboard/settings'); ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-cog"></i> Pengaturan Akun
                    </a>

                    <a href="<?= site_url('auth/logout'); ?>" class="btn btn-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
