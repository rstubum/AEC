<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?= $clientKey ?>"></script>
</head>
<body>

<h2>Checkout Pembayaran</h2>
<button id="pay-button">Bayar Sekarang</button>

<script>
document.getElementById('pay-button').onclick = function () {
    snap.pay('<?= $snapToken ?>', {
        onSuccess: function(result){
            alert('Pembayaran sukses');
        },
        onPending: function(result){
            alert('Menunggu pembayaran');
        },
        onError: function(result){
            alert('Pembayaran gagal');
        }
    });
};
</script>

</body>
</html>
