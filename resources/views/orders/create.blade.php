
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Kantin Kita</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fffaf3;
            color: #333;
        }

        header {
            background: #1e3a8a;
            color: white;
            padding: 22px 8%;
        }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 800px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000012;
            margin-bottom: 20px;
        }

        h2 {
            color: #1e3a8a;
            margin-top: 0;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
            margin-top: 20px;
        }

        .payment-option {
            display: block;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 12px;
            cursor: pointer;
        }

        .payment-option input {
            margin-right: 10px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #f59e0b;
            color: #1e3a8a;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #d97706;
            color: white;
        }

        .error {
            color: #b91c1c;
            margin-bottom: 15px;
        }

        @media (max-width: 600px) {
            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header>
    <a href="{{ route('menu.index') }}">← Kembali ke Menu Kantin Kita</a>
</header>

<div class="container">

    <div class="card">
        <h2>Checkout Pesanan</h2>
        <p>Silakan periksa pesanan sebelum melanjutkan.</p>

        <div id="checkout-items">
            <p>Memuat keranjang...</p>
        </div>

        <div class="total">
            Total: <span id="checkout-total">Rp0</span>
        </div>
    </div>

    <div class="card">
        <h2>Metode Pembayaran</h2>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST" id="checkout-form">
            @csrf

            <input type="hidden" name="items" id="checkout-data">

            <label class="payment-option">
                <input type="radio" name="payment_method" value="tunai"
                    {{ old('payment_method') === 'tunai' ? 'checked' : '' }} required>
                <strong>Tunai</strong>
                <br>
                <small>Bayar langsung di kasir.</small>
            </label>

            <label class="payment-option">
                <input type="radio" name="payment_method" value="transfer_bank"
                    {{ old('payment_method') === 'transfer_bank' ? 'checked' : '' }}>
                <strong>Transfer Bank</strong>
                <br>
                <small>Bayar melalui transfer bank.</small>
            </label>

            <label class="payment-option">
                <input type="radio" name="payment_method" value="qris"
                    {{ old('payment_method') === 'qris' ? 'checked' : '' }}>
                <strong>QRIS</strong>
                <br>
                <small>Bayar menggunakan QRIS.</small>
            </label>

            <button type="submit">Buat Pesanan Sekarang</button>
        </form>
    </div>

</div>

<script>
    const checkoutItems = document.getElementById('checkout-items');
    const checkoutTotal = document.getElementById('checkout-total');
    const checkoutData = document.getElementById('checkout-data');
    const checkoutForm = document.getElementById('checkout-form');

    function formatRupiah(number) {
        return 'Rp' + Number(number).toLocaleString('id-ID');
    }

    let cart = {};

    try {
        cart = JSON.parse(localStorage.getItem('kantin_cart') || '{}');
    } catch (error) {
        cart = {};
    }

    const items = Object.values(cart).filter(item =>
        item && item.id && Number.isInteger(Number(item.quantity)) &&
        Number(item.quantity) > 0
    );

    let total = 0;

    checkoutItems.innerHTML = '';

    if (items.length === 0) {
        checkoutItems.innerHTML = '<p>Keranjang masih kosong. Silakan kembali ke halaman menu.</p>';
        checkoutForm.querySelector('button').disabled = true;
    } else {
        items.forEach(item => {
            const row = document.createElement('div');
            row.className = 'order-item';

            const name = document.createElement('span');
            name.textContent = item.name + ' × ' + item.quantity;

            const subtotal = document.createElement('strong');
            subtotal.textContent = formatRupiah(
                Number(item.price) * Number(item.quantity)
            );

            row.append(name, subtotal);
            checkoutItems.appendChild(row);
        });
    }

    checkoutData.value = JSON.stringify(items.map(item => ({
        id: Number(item.id),
        quantity: Number(item.quantity)
    })));

    // Total di halaman hanya perkiraan.
    // Total sebenarnya dihitung ulang oleh server dari database.
    total = items.reduce((sum, item) =>
        sum + (Number(item.price) * Number(item.quantity)), 0
    );

    checkoutTotal.textContent = formatRupiah(total);

    checkoutForm.addEventListener('submit', function(event) {
        if (items.length === 0) {
            event.preventDefault();
            alert('Keranjang masih kosong.');
        }
    });
</script>

</body>
</html>
