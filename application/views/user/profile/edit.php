<!-- application/views/user/profile/edit.php -->
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Edit Profile</h2>
            
            <?php echo $message; ?>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Form Edit Profile</h5>
                </div>
                <div class="card-body">
                    <?php echo form_open_multipart('profile/edit'); ?>
                        
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Foto Profil</label>
                            <div class="col-md-9">
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo $profile->profile_picture_url; ?>" 
                                         class="img-thumbnail mr-3" 
                                         alt="Current Photo"
                                         style="width: 80px; height: 80px; object-fit: cover;">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="profile_picture" name="profile_picture">
                                        <label class="custom-file-label" for="profile_picture">Pilih file...</label>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Format: JPG, PNG, GIF. Maks: 2MB</small>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="first_name" class="col-md-3 col-form-label">Nama Depan *</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       value="<?php echo set_value('first_name', $profile->first_name); ?>" required>
                                <?php echo form_error('first_name'); ?>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="last_name" class="col-md-3 col-form-label">Nama Belakang</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" id="last_name" name="last_name" 
                                       value="<?php echo set_value('last_name', $profile->last_name); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="phone" class="col-md-3 col-form-label">Telepon</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" id="phone" name="phone" 
                                       value="<?php echo set_value('phone', $profile->phone); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="company" class="col-md-3 col-form-label">Perusahaan</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" id="company" name="company" 
                                       value="<?php echo set_value('company', $profile->company); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <div class="col-md-9 offset-md-3">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-save"></i> Simpan Perubahan
                                </button>
                                <a href="<?php echo site_url('profile'); ?>" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                        
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Untuk menampilkan nama file di input file
document.querySelector('.custom-file-input').addEventListener('change', function(e) {
    var fileName = document.getElementById("profile_picture").files[0].name;
    var nextSibling = e.target.nextElementSibling;
    nextSibling.innerText = fileName;
});
</script>