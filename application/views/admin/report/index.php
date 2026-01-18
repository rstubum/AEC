<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<form method="get" class="form-inline mb-3">
    <input type="date" name="start" class="form-control mr-2"
           value="<?= $this->input->get('start') ?>">
    <input type="date" name="end" class="form-control mr-2"
           value="<?= $this->input->get('end') ?>">
    <button class="btn btn-primary">Filter</button>
</form>

<div class="card shadow">
<div class="card-body table-responsive">

<table class="table table-bordered table-hover">
<thead class="thead-light">
<tr>
    <th>#</th>
    <th>Kode</th>
    <th>User</th>
    <th>Total</th>
    <th>Metode</th>
    <th>Status</th>
    <th>Tanggal</th>
</tr>
</thead>

<tbody>
<?php foreach ($reports as $i => $r): ?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= $r->order_code ?></td>
    <td><?= $r->username ?></td>
    <td>Rp <?= number_format($r->total_price,0,',','.') ?></td>
    <td><?= $r->payment_method ?? '-' ?></td>
    <td>
        <?php if ($r->status == 'approved'): ?>
            <span class="badge badge-success">Paid</span>
        <?php elseif ($r->status == 'waiting'): ?>
            <span class="badge badge-warning">Waiting</span>
        <?php elseif ($r->status == 'rejected'): ?>
            <span class="badge badge-danger">Rejected</span>
        <?php else: ?>
            <span class="badge badge-secondary">No Payment</span>
        <?php endif; ?>
    </td>
    <td><?= date('d M Y', strtotime($r->created_at)) ?></td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</div>
</div>

</div>
