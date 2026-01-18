<div class="container mt-4">
    <div class="row">
        <div class="col-12">

            <h3 class="mb-4">Profile User</h3>

            <!-- Flash / Validation Message -->
            <?php if (!empty($message)): ?>
                <?= $message ?>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Informasi Profile</h5>
                        <a href="<?= site_url('profile/edit'); ?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-edit"></i> Edit Profile
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">

                        <!-- FOTO -->
                        <div class="col-md-3 text-center mb-3">
                            <?php
                                $photo = !empty($profile->profile_picture)
                                    ? base_url('uploads/profiles/' . $profile->profile_picture)
                                    : base_url('assets/img/default-avatar.png');
                            ?>
                            <img src="<?= $photo; ?>"
                                 class="rounded-circle img-thumbnail mb-2"
                                 alt="Profile Picture"
                                 style="width:150px;height:150px;object-fit:cover;">

                            <p class="text-muted mb-0">
                                Member sejak:
                                <br>
                                <strong>
                                    <?= date('d F Y', is_numeric($profile->created_on)
                                        ? $profile->created_on
                                        : strtotime($profile->created_on)); ?>
                                </strong>
                            </p>
                        </div>

                        <!-- DATA -->
                        <div class="col-md-9">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th width="30%">Nama Lengkap</th>
                                    <td id="full-name">
                                        <?= html_escape(trim($profile->first_name.' '.$profile->last_name)); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td id="user-email"><?= html_escape($profile->email); ?></td>
                                </tr>
                                <tr>
                                    <th>Telepon</th>
                                    <td>
                                        <?= !empty($profile->phone)
                                            ? html_escape($profile->phone)
                                            : '<span class="text-muted">Belum diisi</span>'; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Perusahaan</th>
                                    <td>
                                        <?= !empty($profile->company)
                                            ? html_escape($profile->company)
                                            : '<span class="text-muted">Belum diisi</span>'; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Role</th>
                                    <td>
                                        <span class="badge badge-info">
                                            <?= html_escape($profile->group_name ?? 'User'); ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status Akun</th>
                                    <td>
                                        <?php if (!empty($profile->active)): ?>
                                            <span class="badge badge-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-white">
                    <a href="<?= site_url('profile/change_password'); ?>" class="btn btn-warning btn-sm">
                        <i class="fa fa-key"></i> Ganti Password
                    </a>

                    <button id="refresh-profile" class="btn btn-secondary btn-sm float-right">
                        <i class="fa fa-sync"></i> Refresh
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
$(function () {
    $('#refresh-profile').on('click', function () {
        $.getJSON("<?= site_url('profile/get_profile_json'); ?>", function (res) {
            $('#full-name').text(res.first_name + ' ' + res.last_name);
            $('#user-email').text(res.email);
        });
    });
});
</script>
