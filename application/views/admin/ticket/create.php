<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Tiket</h1>

    <div class="card shadow">
        <div class="card-body">

            <form action="<?= base_url('admin/ticket/store') ?>" method="post">

                <div class="form-group">
                    <label>Event</label>
                    <select name="event_id" class="form-control" required>
                        <option value="">-- Pilih Event --</option>
                        <?php foreach ($events as $e): ?>
                            <option value="<?= $e->id ?>"><?= $e->title ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Tiket</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="price" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stock" class="form-control" required>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('admin/ticket') ?>" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>
