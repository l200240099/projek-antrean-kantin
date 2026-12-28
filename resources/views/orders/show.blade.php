
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Kantin Kita</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263247;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,.06);
        }

        h1 {
            margin-top: 0;
            color: #1e3a8a;
        }

        .success {
            padding: 13px;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .error {
            padding: 13px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .queue {
            text-align: center;
            padding: 25px;
            background: #eff6ff;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .queue small {
            color: #64748b;
        }

        .queue h2 {
            font-size: 36px;
            color: #2563eb;
            margin: 8px 0;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .info-item {
            padding: 14px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .info-item small {
            display: block;
            color: #64748b;
            margin-bottom: 6px;
        }

        h3 {
            margin-bottom: 12px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 19px;
            font-weight: bold;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #e5e7eb;
        }

        .payment-box {
            margin-top: 25px;
            padding: 25px;
            border: 1px solid #dbeafe;
            background: #f8fbff;
            border-radius: 12px;
            text-align: center;
        }

        .payment-box h2 {
            color: #1e3a8a;
        }

        #qrcode {
            display: flex;
            justify-content: center;
            margin: 20px auto;
            padding: 12px;
            background: white;
            width: fit-content;
            border: 1px solid #ddd;
            border-radius: 8px;
            min-width: 220px;
            min-height: 220px;
            align-items: center;
        }

        #qrcode img,
        #qrcode canvas {
            max-width: 100%;
            height: auto;
        }

        .simulation-note {
            background: #fef3c7;
            color: #92400e;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .pay-button {
            display: block;
            width: 100%;
            padding: 14px;
            margin-top: 18px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .pay-button:hover {
            background: #1d4ed8;
        }

        .paid {
            margin-top: 25px;
            padding: 20px;
            text-align: center;
            background: #dcfce7;
            color: #166534;
            border-radius: 10px;
        }

        .button {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        @media (max-width: 500px) {
            .info {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }

            .queue h2 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Detail Pesanan</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <div class="queue">
        <small>Nomor Antrean Anda</small>
        <h2>{{ $order->queue_number }}</h2>
        <small>Simpan nomor antrean ini untuk mengambil pesanan.</small>
    </div>

    <div class="info">

        <div class="info-item">
            <small>Nomor Pesanan</small>
            <strong>#{{ $order->id }}</strong>
        </div>

        <div class="info-item">
            <small>Tanggal Pesanan</small>
            <strong>{{ $order->created_at->format('d-m-Y H:i') }}</strong>
        </div>

        <div class="info-item">
            <small>Metode Pembayaran</small>
            <strong>
                @if($order->payment_method === 'tunai')
                    Tunai
                @elseif($order->payment_method === 'transfer_bank')
                    Transfer Bank
                @elseif($order->payment_method === 'qris')
                    QRIS
                @else
                    {{ $order->payment_method }}
                @endif
            </strong>
        </div>

        <div class="info-item">
            <small>Status Pembayaran</small>
            <strong>
                {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
            </strong>
        </div>

        <div class="info-item">
            <small>Status Pesanan</small>
            <strong>{{ ucfirst($order->order_status) }}</strong>
        </div>

    </div>

    <h3>Menu yang Dipesan</h3>

    @foreach($order->orderDetails as $detail)
        <div class="item">
            <div>
                <strong>{{ $detail->menu_name }}</strong><br>
                <small>
                    {{ $detail->quantity }} x
                    Rp{{ number_format($detail->price, 0, ',', '.') }}
                </small>
            </div>

            <strong>
                Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
            </strong>
        </div>
    @endforeach

    <div class="total">
        <span>Total Pembayaran</span>
        <span>Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
    </div>

    {{-- PEMBAYARAN QRIS SIMULASI --}}
    @if($order->payment_method === 'qris')

        @if($order->payment_status === 'belum_dibayar')

            <div class="payment-box">

                <h2>Pembayaran QRIS</h2>

                <p>Silakan pindai QR Code simulasi berikut.</p>

                <h2>
                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                </h2>

                <div id="qrcode">
                    Memuat QR Code...
                </div>

                <div class="simulation-note">
                    <strong>Perhatian!</strong><br>
                    QR Code ini hanya untuk simulasi pembayaran
                    proyek Kantin Kita. Bukan QRIS resmi dan tidak
                    dapat digunakan untuk transaksi sungguhan.
                </div>

                <form action="{{ route('orders.simulate-payment', $order->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah kamu yakin ingin menyelesaikan simulasi pembayaran?')">

                    @csrf

                    <button type="submit" class="pay-button">
                        Simulasikan Pembayaran
                    </button>

                </form>

            </div>

        @elseif($order->payment_status === 'berhasil')

            <div class="paid">
                <h2>✓ Pembayaran Berhasil</h2>
                <p>Simulasi pembayaran QRIS telah berhasil.</p>
                <strong>Pesanan kamu sedang menunggu diproses.</strong>
            </div>

        @endif

    @endif

    <a href="{{ route('menu.index') }}" class="button">
        Kembali ke Menu
    </a>

</div>

@if($order->payment_method === 'qris' && $order->payment_status === 'belum_dibayar')

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    const qrElement = document.getElementById('qrcode');

    const qrData = [
        'SIMULASI KANTIN KITA',
        'PESANAN: {{ $order->id }}',
        'ANTREAN: {{ $order->queue_number }}',
        'TOTAL: {{ $order->total_price }}'
    ].join(' | ');

    if (typeof QRCode !== 'undefined') {
        qrElement.innerHTML = '';

        new QRCode(qrElement, {
            text: qrData,
            width: 200,
            height: 200,
            correctLevel: QRCode.CorrectLevel.M
        });
    } else {
        qrElement.innerHTML =
            '<p>QR Code gagal dimuat. Periksa koneksi internet.</p>';
    }
</script>

@endif

</body>
</html>
