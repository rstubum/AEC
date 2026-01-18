<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?= $clientKey ?>"></script>
</head>
<body>

<button id="pay-button">Bayar Sekarang</button>

// Di dalam view Anda
<script>
document.getElementById('pay-button').onclick = function () {
    var token = '<?= $snapToken ?>'; // Pastikan ini tidak kosong saat di-inspect (F12)
    
    if (!token) {
        alert("Token belum dibuat, periksa koneksi atau konfigurasi server.");
        return;
    }

    snap.pay(token, {
        onSuccess: function(result){ 
            window.location.href = "<?= base_url('payment/success'); ?>"; 
        },
        onPending: function(result){ alert("Menunggu pembayaran"); },
        onError: function(result){ alert("Pembayaran gagal"); }
    });
};

snap.pay(token, {
    onSuccess: function(result){ 
        // Midtrans sudah sukses, arahkan ke halaman riwayat/home
        window.location.href = "<?= base_url('user/home'); ?>"; 
    },
    onPending: function(result){ 
        // User sudah memilih metode bayar tapi belum bayar (misal: VA muncul)
        alert("Silahkan selesaikan pembayaran Anda.");
        window.location.href = "<?= base_url('user/home'); ?>"; 
    },
    onError: function(result){ 
        alert("Pembayaran gagal, silakan coba lagi.");
        window.location.href = "<?= base_url('user/home'); ?>";
    },
    onClose: function(){
        // User menutup popup tanpa memilih metode pembayaran
        alert('Anda menutup jendela pembayaran.');
        window.location.href = "<?= base_url('user/home'); ?>";
    }
});
</script>


</body>
</html>
