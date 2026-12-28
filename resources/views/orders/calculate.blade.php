
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pemesanan Kantin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 30px 15px;
        }

        .container {
            max-width: 650px;
            margin: auto;
        }

        .header {
            background: #2563eb;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .section-title {
            margin-bottom: 15px;
        }

        .section-title p {
            color: #64748b;
            margin-top: 7px;
            font-size: 14px;
        }

        .menu-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .menu-card h3 {
            margin-bottom: 8px;
        }

        .price {
            color: #2563eb;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .menu-card label {
            display: block;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .menu-card input {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        .summary {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-top: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .summary h3 {
            margin-bottom: 18px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .total {
            border-top: 1px solid #e2e8f0;
            padding-top: 18px;
            margin-top: 15px;
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: bold;
        }

        .total-price {
            color: #2563eb;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 20px;
            border: none;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        button:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 15px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 480px) {
            body {
                padding: 15px 10px;
            }

            .header h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Header -->
    <div class="header">
        <h1>Kantin Kita</h1>
        <p>Sistem Pemesanan Kantin</p>
    </div>

    <!-- Judul -->
    <div class="section-title">
        <h2>Pilih Menu Favoritmu</h2>

        <p>
            Silakan tentukan jumlah menu yang ingin dipesan.
        </p>
    </div>

    <!-- Form Pemesanan -->
    <form id="orderForm">

        @csrf

        <!-- Menu 1 -->
        <div class="menu-card">

            <h3>Nasi Goreng</h3>

            <div class="price">Rp15.000</div>

            <label for="qty1">Jumlah Pesanan</label>

            <input
                type="number"
                id="qty1"
                value="2"
                min="0"
                max="100"
                required
            >

        </div>

        <!-- Menu 2 -->
        <div class="menu-card">

            <h3>Es Teh</h3>

            <div class="price">Rp5.000</div>

            <label for="qty2">Jumlah Pesanan</label>

            <input
                type="number"
                id="qty2"
                value="2"
                min="0"
                max="100"
                required
            >

        </div>

        <!-- Tombol -->
        <button type="button" id="calculateButton" onclick="calculate()">
            Hitung Total Pesanan
        </button>

    </form>

    <!-- Hasil Perhitungan -->
    <div class="summary">

        <h3>Ringkasan Pesanan</h3>

        <div id="result">

            <p style="color:#94a3b8; font-size:14px;">
                Hasil perhitungan akan muncul di sini.
            </p>

        </div>

        <div class="total">

            <span>Total Harga</span>

            <span class="total-price" id="total">
                Rp0
            </span>

        </div>

        <div id="errorMessage" class="error"></div>

    </div>

    <!-- Footer -->
    <div class="footer">
        © 2026 Sistem Informasi Antrean Kantin
    </div>

</div>

<script>

// Fungsi format Rupiah
function formatRupiah(angka) {

    return 'Rp' + Number(angka).toLocaleString('id-ID');

}


// Fungsi menghitung total pesanan
async function calculate() {

    const button = document.getElementById('calculateButton');

    const errorMessage = document.getElementById('errorMessage');

    const qty1 = Number(document.getElementById('qty1').value);

    const qty2 = Number(document.getElementById('qty2').value);

    // Validasi jumlah pesanan
    if (
        !Number.isInteger(qty1) ||
        !Number.isInteger(qty2) ||
        qty1 < 0 ||
        qty2 < 0 ||
        qty1 > 100 ||
        qty2 > 100
    ) {

        alert('Masukkan jumlah pesanan antara 0 sampai 100.');

        return;
    }

    // Membuat daftar menu yang dipesan
    const items = [];

    if (qty1 > 0) {

        items.push({
            menu_id: 1,
            quantity: qty1
        });

    }

    if (qty2 > 0) {

        items.push({
            menu_id: 2,
            quantity: qty2
        });

    }

    // Memastikan minimal satu menu dipilih
    if (items.length === 0) {

        alert('Silakan pilih minimal satu menu.');

        return;
    }

    // Menghapus pesan error sebelumnya
    errorMessage.textContent = '';

    // Menonaktifkan tombol selama proses berlangsung
    button.disabled = true;

    button.textContent = 'Menghitung...';

    try {

        // Mengirim data ke Laravel
        const response = await fetch(
            "{{ route('orders.calculate') }}",
            {

                method: "POST",

                credentials: "same-origin",

                headers: {

                    "Content-Type": "application/json",

                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,

                    "Accept": "application/json"

                },

                body: JSON.stringify({
                    items: items
                })

            }
        );

        // Memeriksa apakah respons berasal dari JSON
        const contentType = response.headers.get('content-type') || '';

        if (!contentType.includes('application/json')) {

            if (response.redirected) {

                throw new Error(
                    'Session login tidak aktif. Silakan login kembali.'
                );

            }

            throw new Error(
                'Server tidak mengirim respons JSON. Periksa kembali Controller Laravel.'
            );

        }

        const data = await response.json();

        // Memeriksa status respons
        if (!response.ok) {

            if (response.status === 401) {

                throw new Error(
                    'Kamu belum login. Silakan login kembali.'
                );

            }

            if (response.status === 419) {

                throw new Error(
                    'Session atau token CSRF kedaluwarsa. Refresh halaman dan coba lagi.'
                );

            }

            throw new Error(
                data.message || 'Perhitungan pesanan gagal.'
            );

        }

        // Menampilkan detail pesanan
        const result = document.getElementById('result');

        result.replaceChildren();

        data.details.forEach(item => {

            const row = document.createElement('div');

            row.className = 'summary-item';

            const name = document.createElement('span');

            name.textContent =
                `${item.menu_name} (${item.quantity})`;

            const subtotal = document.createElement('span');

            subtotal.textContent = formatRupiah(item.subtotal);

            row.appendChild(name);

            row.appendChild(subtotal);

            result.appendChild(row);

        });

        // Menampilkan total harga
        document.getElementById('total').textContent =
            formatRupiah(data.total);

    }

    catch (error) {

        errorMessage.textContent = error.message;

        console.error('Kesalahan:', error);

    }

    finally {

        // Mengaktifkan kembali tombol
        button.disabled = false;

        button.textContent = 'Hitung Total Pesanan';

    }

}

</script>

</body>
</html>
