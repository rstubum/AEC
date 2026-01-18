<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Tambah Event</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Form Event
            </h6>
        </div>

        <div class="card-body">

            <form action="<?= base_url('admin/event/store'); ?>"
                  method="post"
                  enctype="multipart/form-data">

                <!-- Nama Event -->
                <div class="form-group">
                    <label>Nama Event</label>
                    <input type="text"
                           name="title"
                           class="form-control <?= form_error('title') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('title'); ?>"
                           placeholder="Masukkan nama event">

                    <div class="invalid-feedback">
                        <?= form_error('title'); ?>
                    </div>
                </div>

                <!-- Kategori -->
                <div class="form-group">
                    <label>Kategori Event</label>
                    <select name="category_id"
                            class="form-control <?= form_error('category_id') ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c->id; ?>"
                                <?= set_select('category_id', $c->id); ?>>
                                <?= $c->name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <div class="invalid-feedback">
                        <?= form_error('category_id'); ?>
                    </div>
                </div>

                <!-- Lokasi -->
                <div class="form-group">
                    <label>Lokasi Event</label>
                    <input type="text"
                           name="location"
                           class="form-control <?= form_error('location') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('location'); ?>"
                           placeholder="Masukkan lokasi event">

                    <div class="invalid-feedback">
                        <?= form_error('location'); ?>
                    </div>
                </div>

                <!-- Tanggal -->
                <div class="form-group">
                    <label>Tanggal Event</label>
                    <input type="date"
                           name="event_date"
                           class="form-control <?= form_error('event_date') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('event_date'); ?>">

                    <div class="invalid-feedback">
                        <?= form_error('event_date'); ?>
                    </div>
                </div>

                <!-- Jam -->
                <div class="form-group">
                    <label>Jam Event</label>
                    <input type="time"
                           name="event_time"
                           class="form-control <?= form_error('event_time') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('event_time'); ?>">

                    <div class="invalid-feedback">
                        <?= form_error('event_time'); ?>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="form-group">
                    <label>Deskripsi Event</label>
                    <textarea name="description"
                              rows="4"
                              class="form-control <?= form_error('description') ? 'is-invalid' : '' ?>"
                              placeholder="Deskripsi singkat event"><?= set_value('description'); ?></textarea>

                    <div class="invalid-feedback">
                        <?= form_error('description'); ?>
                    </div>
                </div>

                <!-- Poster -->
                <div class="form-group">
                    <label>Poster Event</label>
                    <input type="file"
                           name="banner"
                           class="form-control-file <?= form_error('banner') ? 'is-invalid' : '' ?>">

                    <small class="text-muted">
                        Format JPG / PNG / WEBP, max 2MB
                    </small>

                    <div class="text-danger small">
                        <?= form_error('banner'); ?>
                    </div>
                </div>

                <!-- Button -->
                <div class="text-right">
                    <a href="<?= base_url('admin/event'); ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Event
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
