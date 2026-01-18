<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Generate Tiket</h1>

    <div class="card shadow">
        <div class="card-body">
            <form action="<?= base_url('admin/event/generate_process'); ?>" method="post">
                <input type="hidden" name="event_id" value="<?= $event->id ?>">

                <div class="form-group">
                    <label>Event</label>
                    <input type="text" class="form-control" value="<?= $event->title ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Jumlah Tiket</label>
                    <input type="number" name="qty" class="form-control" min="1" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Generate
                </button>

                <a href="<?= base_url('admin/event'); ?>" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
