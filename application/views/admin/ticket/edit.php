<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Edit Tiket</h1>

    <div class="card shadow mb-4">
        <div class="card-body">

            <form action="<?= base_url('admin/ticket/update/'.$ticket->id); ?>" method="post">

                <div class="form-group">
                    <label>Event</label>
                    <select name="event_id" class="form-control" required>
                        <?php foreach ($events as $e): ?>
                            <option value="<?= $e->id ?>"
                                <?= $e->id == $ticket->event_id ? 'selected' : '' ?>>
                                <?= $e->title ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Tiket</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="<?= $ticket->name ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number"
                           name="price"
                           class="form-control"
                           value="<?= $ticket->price ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number"
                           name="stock"
                           class="form-control"
                           value="<?= $ticket->stock ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>

                <a href="<?= base_url('admin/ticket'); ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
