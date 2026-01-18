<div class="container py-4">
    <!-- PAGE HEADER -->
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-2">
                    <i class="fas fa-history text-primary me-2"></i>Riwayat Transaksi
                </h1>
                <p class="text-muted mb-0">
                    Lihat semua transaksi tiket event Anda
                </p>
            </div>
            <div>
                <a href="<?= site_url('user/home') ?>" class="btn btn-outline-primary">
                    <i class="fas fa-calendar-alt me-2"></i>Cari Event
                </a>
            </div>
        </div>
    </div>

    <!-- ORDERS LIST -->
    <?php if (empty($orders)): ?>
        <!-- EMPTY STATE -->
        <div class="text-center py-5 my-4">
            <div class="empty-icon mb-4">
                <i class="fas fa-shopping-cart fa-4x text-muted opacity-50"></i>
            </div>
            <h4 class="mb-3">Belum Ada Transaksi</h4>
            <p class="text-muted mb-4">
                Anda belum memiliki riwayat transaksi. Mulai pesan tiket event favorit Anda!
            </p>
            <a href="<?= site_url('user/home') ?>" class="btn btn-primary btn-lg">
                <i class="fas fa-calendar-alt me-2"></i>Browse Events
            </a>
        </div>
    <?php else: ?>
        <!-- ORDERS SUMMARY -->
        <div class="row mb-4">
            <?php
            // Hitung statistik
            $total_orders = count($orders);
            $pending_orders = 0;
            $paid_orders = 0;
            $cancel_orders = 0;
            
            foreach ($orders as $order) {
                if ($order->status == 'pending') $pending_orders++;
                elseif ($order->status == 'paid') $paid_orders++;
                elseif ($order->status == 'cancel') $cancel_orders++;
            }
            ?>
            
            <div class="col-md-3 col-6 mb-3">
                <div class="card border-0 bg-primary bg-opacity-10">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="icon-circle bg-primary text-white">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold fs-4"><?= $total_orders ?></div>
                                <div class="text-muted small">Total Transaksi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3">
                <div class="card border-0 bg-success bg-opacity-10">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="icon-circle bg-success text-white">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold fs-4"><?= $paid_orders ?></div>
                                <div class="text-muted small">Lunas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3">
                <div class="card border-0 bg-warning bg-opacity-10">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="icon-circle bg-warning text-dark">
                                    <i class="fas fa-clock"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold fs-4"><?= $pending_orders ?></div>
                                <div class="text-muted small">Pending</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-6 mb-3">
                <div class="card border-0 bg-danger bg-opacity-10">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="icon-circle bg-danger text-white">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="fw-bold fs-4"><?= $cancel_orders ?></div>
                                <div class="text-muted small">Dibatalkan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TRANSACTIONS LIST -->
        <div class="transactions-list">
            <?php foreach ($orders as $order): ?>
                <div class="card order-card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        
                        <!-- HEADER -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="mb-1">
                                    <strong><?= htmlspecialchars($order->order_code) ?></strong>
                                </h5>
                                <small class="text-muted">
                                    <i class="far fa-clock me-1"></i>
                                    <?= date('d M Y, H:i', strtotime($order->created_at)) ?>
                                </small>
                            </div>

                            <!-- STATUS ORDER -->
                            <div>
                                <?php if ($order->status == 'pending'): ?>
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i>Pending
                                    </span>
                                <?php elseif ($order->status == 'paid'): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Paid
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>Cancel
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- BODY -->
                        <div class="row align-items-center mb-3">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Total Pembayaran</small>
                                <div class="h4 text-primary mb-0">
                                    Rp <?= number_format($order->total_price, 0, ',', '.') ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6 text-md-end">
                                <!-- PAYMENT STATUS -->
                                <div>
                                    <?php 
                                    $payment_status = isset($order->payment_status) ? $order->payment_status : '';
                                    ?>
                                    <?php if ($payment_status == 'waiting'): ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-hourglass-half me-1"></i>Menunggu Verifikasi
                                        </span>
                                    <?php elseif ($payment_status == 'approved'): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Lunas
                                        </span>
                                    <?php elseif ($payment_status == 'rejected'): ?>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i>Ditolak
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-money-bill-wave me-1"></i>Belum Bayar
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- ACTION BUTTONS -->
                        <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
                            <a href="<?= site_url('user/order/detail/'.$order->id) ?>"
                               class="btn btn-outline-primary">
                                <i class="fas fa-eye me-2"></i>Detail
                            </a>

                            <?php 
                            // Logika tombol Bayar Sekarang
                            $show_pay_button = false;
                            if ($order->status == 'pending') {
                                if (empty($payment_status) || $payment_status == 'rejected' || $payment_status == 'waiting') {
                                    $show_pay_button = true;
                                }
                            }
                            ?>
                            
                            <?php if ($show_pay_button): ?>
                                <a href="<?= site_url('user/payment/upload/'.$order->id) ?>"
                                   class="btn btn-primary">
                                    <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- CSS STYLES -->
<style>
/* Page Header */
.page-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 2rem;
}

/* Icon Circles */
.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

/* Order Card */
.order-card {
    border-radius: 15px;
    transition: all 0.3s ease;
    border: 1px solid #e0e0e0;
}

.order-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    border-color: #4e73df;
}

/* Empty State */
.empty-icon {
    opacity: 0.5;
}

/* Badge Styles */
.badge {
    padding: 0.5em 1em;
    font-weight: 500;
    border-radius: 20px;
}

.bg-warning {
    background-color: #f6c23e !important;
    color: #000 !important;
}

.bg-success {
    background-color: #1cc88a !important;
}

.bg-danger {
    background-color: #e74a3b !important;
}

.bg-info {
    background-color: #36b9cc !important;
}

.bg-secondary {
    background-color: #858796 !important;
}

/* Responsive */
@media (max-width: 768px) {
    .page-header {
        padding: 1.5rem;
    }
    
    .order-card .card-body {
        padding: 1.5rem !important;
    }
    
    .order-card .d-flex {
        flex-direction: column;
        align-items: stretch !important;
    }
    
    .order-card .text-md-end {
        text-align: left !important;
        margin-top: 1rem;
    }
    
    .order-card .d-flex.justify-content-end {
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .order-card .btn {
        width: 100%;
        text-align: center;
    }
}

/* Print Styles */
@media print {
    .btn, .badge {
        display: none !important;
    }
    
    .order-card {
        border: 1px solid #000 !important;
        break-inside: avoid;
    }
}
</style>

<!-- JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Print functionality
    window.printTransactions = function() {
        window.print();
    };

    // Filter by status (jika ada filter di URL)
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    
    if (status) {
        // Scroll to first order with this status
        const firstOrder = document.querySelector(`.order-card .badge.bg-${status === 'pending' ? 'warning' : status === 'paid' ? 'success' : 'danger'}`);
        if (firstOrder) {
            firstOrder.closest('.order-card').scrollIntoView({ behavior: 'smooth' });
        }
    }

    // Auto-close alerts (jika ada)
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.classList.remove('show');
            setTimeout(() => alert.remove(), 150);
        }, 5000);
    });
});
</script>