<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Tiket</h1>
        <a href="<?= base_url('admin/ticket/create'); ?>"
           class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Tiket
        </a>
    </div>

    <!-- Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-ticket-alt mr-1"></i> Daftar Tiket
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable">
                    <thead class="thead-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Event</th>
                            <th>Nama Tiket</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($tickets)): ?>
                            <?php foreach ($tickets as $i => $t): ?>
                                <?php
                                    $available = ($t->stock > 0);
                                ?>
                                <tr>
                                    <!-- NO -->
                                    <td class="text-center"><?= $i + 1 ?></td>

                                    <!-- EVENT -->
                                    <td><?= htmlspecialchars($t->event_title ?? '-') ?></td>

                                    <!-- NAMA -->
                                    <td class="font-weight-bold">
                                        <?= htmlspecialchars($t->name) ?>
                                    </td>

                                    <!-- HARGA -->
                                    <td class="text-right">
                                        Rp <?= number_format($t->price, 0, ',', '.') ?>
                                    </td>

                                    <!-- STOK -->
                                    <td class="text-center">
                                        <?php if ($available): ?>
                                            <span class="badge badge-info px-3">
                                                <?= $t->stock ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary px-3">
                                                0
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- STATUS -->
                                    <td class="text-center">
                                        <?php if ($available): ?>
                                            <span class="badge badge-success">
                                                <i class="fas fa-check-circle"></i> Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times-circle"></i> Habis
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- AKSI -->
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="<?= base_url('admin/ticket/edit/'.$t->id); ?>"
                                               class="btn btn-warning btn-sm"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a href="<?= base_url('admin/ticket/delete/'.$t->id); ?>"
                                               class="btn btn-danger btn-sm"
                                               title="Hapus"
                                               onclick="return confirm('Hapus tiket ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle"></i> Data tiket belum tersedia
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
