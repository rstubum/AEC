<div class="modal fade" id="proofModal<?= $p->id ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    Bukti Pembayaran - <?= $p->order_code ?>
                </h5>
                <button class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body text-center">
                <img src="<?= base_url('uploads/payments/'.$p->proof) ?>"
                     class="img-fluid rounded shadow">
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
