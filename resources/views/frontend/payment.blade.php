<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pembayaran</title>

    <!-- Snap.js (atur via .env: MIDTRANS_SNAP_SCRIPT & MIDTRANS_CLIENT_KEY) -->
    <script src="{{ env('MIDTRANS_SNAP_SCRIPT') }}" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <style>
        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            padding: 24px;
        }

        #pay-btn {
            padding: 10px 16px;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }

        #hint {
            font-size: 12px;
            opacity: .8;
        }
    </style>
</head>

<body>
    <h1>Pembayaran</h1>
    <p id="hint">Popup pembayaran akan terbuka otomatis. Jika tidak, klik tombol di bawah.</p>
    <button id="pay-btn">Bayar</button>
    <pre id="result-json" style="white-space:pre-wrap;font-size:12px;"></pre>

    <script>
        (function() {
            const snapToken = "{{ $snapToken }}";
            const orderId = "{{ $orderId }}";
            const finishUrl = "{{ route('midtrans.finish') }}"; // /sukses/payment (query)

            const $btn = document.getElementById('pay-btn');
            const $log = document.getElementById('result-json');
            const $hint = document.getElementById('hint');

            if (!snapToken || !orderId) {
                alert('Token pembayaran tidak ditemukan. Silakan ulangi proses donasi.');
                console.error('Missing snapToken/orderId', {
                    snapToken,
                    orderId
                });
            }

            let opened = false; // cegah double open
            let tries = 0;
            const MAX_TRIES = 50; // ~5 detik

            function logJSON(obj) {
                try {
                    $log.textContent = JSON.stringify(obj, null, 2);
                } catch {}
            }

            function redirectFinish() {
                window.location.href = finishUrl + "?order_id=" + encodeURIComponent(orderId);
            }

            function openSnap() {
                if (opened) return;
                if (!window.snap || !window.snap.pay) {
                    if (tries++ < MAX_TRIES) return setTimeout(openSnap, 100);
                    alert('Gagal memuat Snap.js. Coba muat ulang halaman.');
                    return;
                }

                opened = true;
                $btn.disabled = true;

                window.snap.pay(snapToken, {
                    onSuccess: function(result) {
                        logJSON(result);
                        redirectFinish(); // transaksi sukses → finish
                    },
                    onPending: function(result) {
                        logJSON(result);
                        redirectFinish(); // pending → biar server/notification yang finalize
                    },
                    onError: function(result) {
                        logJSON(result);
                        alert('Pembayaran gagal. Silakan coba lagi.');
                        // tetap di halaman ini supaya user bisa klik Bayar lagi
                        opened = false;
                        $btn.disabled = false;
                    },
                    onClose: function() {
                        // JANGAN redirect di onClose → menghindari 404 "Transaction doesn't exist"
                        alert(
                            'Popup pembayaran ditutup sebelum selesai. Silakan klik "Bayar" untuk melanjutkan.');
                        opened = false;
                        $btn.disabled = false;
                    }
                });
            }

            // Auto-open saat halaman siap
            document.addEventListener('DOMContentLoaded', openSnap);
            // Fallback tombol
            $btn.addEventListener('click', openSnap);
        })();
    </script>
</body>

</html>
