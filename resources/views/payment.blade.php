<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran Warritix</title>

    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>
</head>

<body>

    <h2>Pembayaran Tiket Warritix</h2>

    <p>Order ID: {{ $order->order_code }}</p>

    <p>Total:
        Rp {{ number_format($order->total_price, 0, ',', '.') }}
    </p>

    <button id="pay-button">Bayar Sekarang</button>

    <script>
        document.getElementById('pay-button')
            .addEventListener('click', function () {

                window.snap.pay('{{ $snapToken }}', {

                    onSuccess: function(result) {
                        window.location.href =
                            '/payment/success';
                    },

                    onPending: function(result) {
                        alert('Pembayaran masih menunggu.');
                    },

                    onError: function(result) {
                        alert('Pembayaran gagal.');
                    },

                    onClose: function() {
                        alert('Kamu menutup halaman pembayaran.');
                    }

                });

            });
    </script>

</body>
</html>