
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Kantin Kita</title>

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
            padding: 25px 8%;
        }

        header h1 {
            margin: 0;
        }

        .container {
            padding: 30px 8%;
        }

        h2 {
            color: #1e3a8a;
            margin-bottom: 20px;
        }

        .menu-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .menu-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000012;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 16px #00000018;
        }

        .menu-card h3 {
            margin-top: 0;
            color: #1e3a8a;
        }

        .price {
            color: #d97706;
            font-weight: bold;
        }

        .menu-card button {
            background: #f59e0b;
            color: #1e3a8a;
            border: none;
            padding: 10px 15px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s;
        }

        .menu-card button:hover {
            background: #d97706;
            color: white;
        }

        .menu-image {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 12px;
            display: block;
        }

        /* Keranjang Pesanan */
        .cart-section {
            margin-top: 45px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000012;
            border-top: 5px solid #1e3a8a;
        }

        .cart-section h2 {
            margin-top: 0;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-info {
            flex: 1;
        }

        .cart-info h3 {
            margin: 0 0 7px;
            font-size: 16px;
            color: #1e3a8a;
        }

        .cart-info p {
            margin: 0;
            color: #d97706;
            font-weight: bold;
        }

        .quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity button,
        .remove-button {
            border: none;
            cursor: pointer;
            border-radius: 5px;
            padding: 7px 11px;
        }

        .quantity button {
            background: #fef3c7;
            color: #1e3a8a;
            font-weight: bold;
        }

        .quantity button:hover {
            background: #f59e0b;
        }

        .remove-button {
            background: #fee2e2;
            color: #b91c1c;
        }

        .cart-total {
            text-align: right;
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .empty-cart {
            color: #777;
            text-align: center;
            padding: 20px 0;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 5%;
            }

            header {
                padding: 25px 5%;
            }

            .cart-section {
                padding: 18px;
            }

            .cart-item {
                flex-wrap: wrap;
            }

            .cart-total {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>Kantin Kita</h1>
    <p>Temukan makanan dan minuman favoritmu!</p>
</header>

<div class="container">

    <h2>Menu Makanan</h2>

    <div class="menu-list">
        @forelse ($menus->where('kategori', 'Makanan') as $menu)
            <div class="menu-card">

                @if ($menu->gambar)
                    <img src="{{ asset('images/menu/' . $menu->gambar) }}"
                         alt="{{ $menu->nama_menu }}"
                         class="menu-image">
                @endif

                <h3>{{ $menu->nama_menu }}</h3>

                <p class="price">
                    Rp{{ number_format($menu->harga, 0, ',', '.') }}
                </p>

                <button
                    class="add-button"
                    data-id="{{ $menu->id }}"
                    data-name="{{ $menu->nama_menu }}"
                    data-price="{{ $menu->harga }}">
                    + Tambah
                </button>
            </div>
        @empty
            <p>Belum ada menu makanan.</p>
        @endforelse
    </div>

    <h2 style="margin-top: 40px;">Menu Minuman</h2>

    <div class="menu-list">
        @forelse ($menus->where('kategori', 'Minuman') as $menu)
            <div class="menu-card">

                @if ($menu->gambar)
                    <img src="{{ asset('images/menu/' . $menu->gambar) }}"
                         alt="{{ $menu->nama_menu }}"
                         class="menu-image">
                @endif

                <h3>{{ $menu->nama_menu }}</h3>

                <p class="price">
                    Rp{{ number_format($menu->harga, 0, ',', '.') }}
                </p>

                <button
                    class="add-button"
                    data-id="{{ $menu->id }}"
                    data-name="{{ $menu->nama_menu }}"
                    data-price="{{ $menu->harga }}">
                    + Tambah
                </button>
            </div>
        @empty
            <p>Belum ada menu minuman.</p>
        @endforelse
    </div>

    <!-- Keranjang Pesanan -->
    <div class="cart-section" id="keranjang">
        <h2>Keranjang Pesanan (<span id="cart-count">0</span>)</h2>

        <div id="cart-items">
            <p class="empty-cart">Keranjang masih kosong.</p>
        </div>

        <div class="cart-total">
            Total: <span id="cart-total">Rp0</span>
        </div>
    </div>

</div>

<script>
    const cart = {};

    const cartItems = document.getElementById('cart-items');
    const cartCount = document.getElementById('cart-count');
    const cartTotal = document.getElementById('cart-total');

    function formatRupiah(number) {
        return 'Rp' + Number(number).toLocaleString('id-ID');
    }

    function renderCart() {
        cartItems.innerHTML = '';

        const items = Object.values(cart);

        let total = 0;
        let jumlah = 0;

        if (items.length === 0) {
            cartItems.innerHTML =
                '<p class="empty-cart">Keranjang masih kosong.</p>';
        }

        items.forEach(item => {
            const subtotal = item.price * item.quantity;

            total += subtotal;
            jumlah += item.quantity;

            const row = document.createElement('div');
            row.className = 'cart-item';

            const info = document.createElement('div');
            info.className = 'cart-info';

            const name = document.createElement('h3');
            name.textContent = item.name;

            const price = document.createElement('p');
            price.textContent = formatRupiah(subtotal);

            info.append(name, price);

            const controls = document.createElement('div');
            controls.className = 'quantity';

            const minus = document.createElement('button');
            minus.textContent = '-';
            minus.dataset.action = 'minus';
            minus.dataset.id = item.id;
            minus.setAttribute('aria-label', 'Kurangi jumlah');

            const qty = document.createElement('span');
            qty.textContent = item.quantity;

            const plus = document.createElement('button');
            plus.textContent = '+';
            plus.dataset.action = 'plus';
            plus.dataset.id = item.id;
            plus.setAttribute('aria-label', 'Tambah jumlah');

            const remove = document.createElement('button');
            remove.textContent = 'Hapus';
            remove.className = 'remove-button';
            remove.dataset.action = 'remove';
            remove.dataset.id = item.id;

            controls.append(minus, qty, plus, remove);
            row.append(info, controls);

            cartItems.appendChild(row);
        });

        cartCount.textContent = jumlah;
        cartTotal.textContent = formatRupiah(total);
    }

    document.addEventListener('click', function(event) {
        const addButton = event.target.closest('.add-button');

        if (addButton) {
            const id = addButton.dataset.id;

            if (cart[id]) {
                cart[id].quantity++;
            } else {
                cart[id] = {
                    id: id,
                    name: addButton.dataset.name,
                    price: Number(addButton.dataset.price),
                    quantity: 1
                };
            }

            renderCart();
            return;
        }

        const actionButton = event.target.closest('[data-action]');

        if (!actionButton) return;

        const id = actionButton.dataset.id;
        const action = actionButton.dataset.action;

        if (!cart[id]) return;

        if (action === 'plus') {
            cart[id].quantity++;
        } else if (action === 'minus') {
            cart[id].quantity--;

            if (cart[id].quantity <= 0) {
                delete cart[id];
            }
        } else if (action === 'remove') {
            delete cart[id];
        }

        renderCart();
    });
</script>

</body>
</html>
