<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Checkout</title>
</head>
<body>
    <h2>Order: <?php echo htmlspecialchars($order->order_code ?? ''); ?></h2>
    <p>Total: <?php echo number_format($order->total_price ?? 0); ?></p>

    <button id="pay-button">Pay Now</button>

    <?php
    $ci = get_instance();
    $mid = $ci->config->item('midtrans');
    $is_prod = !empty($mid['is_production']);
    $snap_js = $is_prod ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
    ?>

    <script src="<?php echo $snap_js; ?>" data-client-key="<?php echo htmlspecialchars($clientKey); ?>"></script>
    <script>
        var snapToken = '<?php echo $snapToken; ?>';
        document.getElementById('pay-button').addEventListener('click', function () {
            snap.pay(snapToken, {
                onSuccess: function(result){ window.location = '<?php echo site_url('checkout/finish'); ?>'; },
                onPending: function(result){ window.location = '<?php echo site_url('checkout/finish'); ?>'; },
                onError: function(result){ alert('Payment error'); }
            });
        });
    </script>
</body>
</html>
