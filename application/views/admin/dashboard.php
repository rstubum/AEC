<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <div class="row">

        <!-- Total Event -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Total Event
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?= $total_event ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Order -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Total Order
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?= $total_order ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Total Pendapatan
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp <?= number_format($total_paid, 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Payment -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Menunggu Verifikasi
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        <?= $payment_pending ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Grafik Pendapatan 7 Hari Terakhir
                </h6>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>


</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById('revenueChart');
    if (!ctx) {
        console.error('Canvas revenueChart tidak ditemukan');
        return;
    }

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $chart_dates ?>,
            datasets: [{
                label: 'Pendapatan',
                data: <?= $chart_totals ?>,
                fill: true,
                tension: 0.4,
                backgroundColor: 'rgba(78,115,223,0.1)',
                borderColor: 'rgba(78,115,223,1)',
                borderWidth: 2,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

});
</script>

<script>
console.log('chart dates:', <?= $chart_dates ?>);
console.log('chart totals:', <?= $chart_totals ?>);
</script>

