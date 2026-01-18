<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Data Pembayaran
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Order Code</th>
                            <th>User</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($payments as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $p->order_code ?></td>
                            <td><?= $p->username ?></td>
                            <td>Rp <?= number_format($p->total_price,0,',','.') ?></td>
                            <td>
                                <?php if ($p->status == 'waiting'): ?>
                                    <span class="badge badge-warning">Menunggu</span>
                                <?php elseif ($p->status == 'approved'): ?>
                                    <span class="badge badge-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Rejected</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info"
                                        data-toggle="modal"
                                        data-target="#proofModal<?= $p->id ?>">
                                    <i class="fas fa-image"></i> Lihat
                                </button>
                            </td>
                            <td>
                                <?php if ($p->status == 'waiting'): ?>
                                    <a href="<?= base_url('admin/payment/approve/'.$p->id) ?>"
                                       class="btn btn-sm btn-success"
                                       onclick="return confirm('Approve pembayaran ini?')">
                                        <i class="fas fa-check"></i>
                                    </a>

                                    <a href="<?= base_url('admin/payment/reject/'.$p->id) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Reject pembayaran ini?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php $this->load->view('admin/payment/_modal_proof', ['p' => $p]); ?>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
