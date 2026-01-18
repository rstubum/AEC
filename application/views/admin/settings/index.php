<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800"><?= $title ?? 'Pengaturan Akun'; ?></h1>

    <div class="row">

        <!-- UPDATE PROFILE -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Ubah Informasi Profil
                    </h6>
                </div>

                <div class="card-body">
                    <form action="<?= site_url('admin/setting/update_profile'); ?>" method="post">
                        
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" class="form-control" value="<?= $user->username; ?>" disabled>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= $user->email; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Nama Depan</label>
                            <input type="text" name="first_name" class="form-control"
                                   value="<?= $user->first_name; ?>">
                        </div>

                        <div class="form-group">
                            <label>Nama Belakang</label>
                            <input type="text" name="last_name" class="form-control"
                                   value="<?= $user->last_name; ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- CHANGE PASSWORD -->
        <div class="col-lg-6">
            <div class="card shadow mb-4 border-left-danger">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">
                        Ganti Password
                    </h6>
                </div>

                <div class="card-body">
                    <form action="<?= site_url('admin/setting/change_password'); ?>" method="post">

                        <div class="form-group">
                            <label>Password Lama</label>
                            <input type="password" name="old_password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="new_password_confirm" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-key"></i> Ganti Password
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
