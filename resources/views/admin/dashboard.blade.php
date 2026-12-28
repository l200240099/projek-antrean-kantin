```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kantin Kita</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #fffaf3;
            color: #333;
        }

        .navbar {
            background: #1e3a8a;
            color: white;
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar h2 {
            margin: 0;
        }

        .logout-button {
            background: #f59e0b;
            color: #1e3a8a;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        .container {
            padding: 35px 5%;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .welcome h1 {
            color: #1e3a8a;
            margin-top: 0;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
            border-left: 5px solid #f59e0b;
        }

        .card h3 {
            color: #64748b;
            font-size: 15px;
        }

        .card h1 {
            color: #1e3a8a;
            font-size: 30px;
        }

        .menu-actions {
            margin-top: 30px;
        }

        .action-link {
            display: inline-block;
            background: #1e3a8a;
            color: white;
            padding: 12px 20px;
            border-radius: 7px;
            text-decoration: none;
            margin: 5px;
            font-weight: bold;
        }

        .action-link:hover {
            background: #172554;
        }

        @media(max-width: 600px) {
            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>KANTIN KITA</h2>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>
    </div>

    <div class="container">

        <div class="welcome">
            <h1>Dashboard Admin</h1>

            <p>
                Selamat datang,
                <strong>{{ auth()->user()->name }}</strong>!
            </p>

            <p>
                Kelola data dan aktivitas Kantin Kita melalui halaman ini.
            </p>
        </div>

        <!-- Statistik Dashboard -->

        <div class="cards">

            <div class="card">
                <h3>Total Pelanggan</h3>
                <h1>{{ $totalPelanggan }}</h1>
            </div>

            <div class="card">
                <h3>Pesanan Hari Ini</h3>
                <h1>{{ $pesananHariIni }}</h1>
            </div>

            <div class="card">
                <h3>Pesanan Diproses</h3>
                <h1>{{ $pesananDiproses }}</h1>
            </div>

            <div class="card">
                <h3>Menunggu Pembayaran</h3>
                <h1>{{ $menungguPembayaran }}</h1>
            </div>

        </div>

        <!-- Menu Pengelolaan -->

        <div class="menu-actions">

            <h2>Menu Pengelolaan</h2>

            <a href="{{ route('admin.antrean.index') }}"
               class="action-link">
                Manajemen Antrean
            </a>

            <a href="{{ route('admin.pelanggan.index') }}"
               class="action-link">
                Data Pelanggan
            </a>

            <a href="{{ route('admin.menu.index') }}"
               class="action-link">
                Kelola Menu
            </a>

        </div>

    </div>

</body>
</html>
