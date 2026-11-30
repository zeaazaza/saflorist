<!DOCTYPE html>
<html>
<head>
    <title>Tes Midtrans</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
<body>
    <button id="bayar">Bayar Sekarang</button>
    <script>
        document.getElementById('bayar').onclick = function () {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function (r) { alert('Berhasil'); console.log(r); },
                onPending: function (r) { alert('Menunggu pembayaran'); console.log(r); },
                onError: function (r) { alert('Gagal'); console.log(r); }
            });
        };
    </script>
</body>
</html>