<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Event</h1>
        <a href="<?= base_url('admin/event/create'); ?>"
           class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Event
        </a>
    </div>

    <!-- Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Event</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%">
                    <thead class="thead-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Event</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Status Event</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($events as $key => $e): ?>
                        <tr>
                            <td><?= $key + 1; ?></td>

                            <td class="font-weight-bold"><?= $e->title; ?></td>

                            <td>
                                <span class="badge badge-info">
                                    <?= $e->category_name ?? '-'; ?>
                                </span>
                            </td>

                            <td><?= date('d M Y', strtotime($e->event_date)); ?></td>

                            <!-- STATUS EVENT -->
                            <td>
                                <?php if ($e->status == 'aktif'): ?>
                                    <span class="badge badge-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>


                            <!-- AKSI -->
                            <td>

                                <a href="<?= base_url('admin/ticket/index/'.$e->id); ?>"
                                   class="btn btn-info btn-sm">
                                   <i class="fas fa-ticket-alt"></i>
                                </a>

                                <a href="<?= base_url('admin/event/edit/'.$e->id); ?>"
                                   class="btn btn-warning btn-sm mb-1">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="<?= base_url('admin/event/delete/'.$e->id); ?>"
                                   class="btn btn-danger btn-sm mb-1"
                                   onclick="return confirm('Yakin ingin menghapus event ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    