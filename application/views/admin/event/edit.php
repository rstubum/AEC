<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Event</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Form Edit Event
            </h6>
        </div>

        <div class="card-body">

            <form action="<?= base_url('admin/event/update/'.$event->id); ?>"
                  method="post"
                  enctype="multipart/form-data">

                <!-- Nama Event -->
                <div class="form-group">
                    <label>Nama Event</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="<?= $event->title; ?>"
                           required>
                </div>

                <!-- Kategori -->
                <div class="form-group">
                    <label>Kategori Event</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c->id; ?>"
                                <?= $event->category_id == $c->id ? 'selected' : ''; ?>>
                                <?= $c->name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tanggal -->
                <div class="form-group">
                    <label>Tanggal Event</label>
                    <input type="date"
                           name="event_date"
                           class="form-control"
                           value="<?= $event->event_date; ?>"
                           required>
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="aktif"
                            <?= $event->status == 'aktif' ? 'selected' : ''; ?>>
                            Aktif
                        </option>
                        <option value="nonaktif"
                            <?= $event->status == 'nonaktif' ? 'selected' : ''; ?>>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="form-group">
                    <label>Deskripsi Event</label>
                    <textarea name="description"
                              rows="4"
                              class="form-control"><?= $event->description; ?></textarea>
                </div>

                <!-- Poster Lama -->
                <?php if (!empty($event->poster)): ?>
                <div class="form-group">
                    <label>Poster Saat Ini</label><br>
                    <img src="<?= base_url('uploads/event/'.$event->poster); ?>"
                         class="img-thumbnail mb-2"
                         width="200">
                </div>
                <?php endif; ?>

                <!-- Poster Baru -->
                <div class="form-group">
                    <label>Ganti Poster (opsional)</label>
                    <input type="file" name="poster" class="form-control-file">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti poster
                    </small>
                </div>

                <hr>

                <!-- Button -->
                <div class="text-right">
                    <a href="<?= base_url('admin/event'); ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update Event
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
