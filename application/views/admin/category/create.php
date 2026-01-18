<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Tambah Kategori Event</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Form Kategori
            </h6>
        </div>

        <div class="card-body">

            <form action="<?= base_url('admin/category/store'); ?>" method="post">

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Contoh: Music, Pameran Seni"
                           required>
                </div>

                <div class="text-right">
                    <a href="<?= base_url('admin/category'); ?>"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
