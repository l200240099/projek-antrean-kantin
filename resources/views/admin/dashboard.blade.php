
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Antrean Kantin</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
        }

        .navbar {
            background: #1e3a8a;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            padding: 30px;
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
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.05);
        }

        .card h3 {
            color: #64748b;
            font-size: 15px;
        }

        .card h1 {
            color: #1e3a8a;
        }

        button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h3>Admin Antrean Kantin</h3>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <div class="container">
        <h2>Dashboard Admin</h2>

        <p>
            Selamat datang,
            <strong>{{ auth()->user()->name }}</strong>!
        </p>

    <div style="margin: 25px 0;">
        <a href="{{ route('admin.antrean.index') }}"
        style="
           display: inline-block;
           background: #2563eb;
           color: white;
           padding: 12px 20px;
           border-radius: 6px;
           text-decoration: none;
           font-weight: bold;
       ">
        Manajemen Antrean
        </a>

        <a href="{{ route('admin.pelanggan.index') }}"
        style="
            display: inline-block;
            background: #16a34a;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-left: 8px;
        ">
            Data Pelanggan
        </a>
    </div>
        <div class="cards">
            <div class="card">
                <h3>Total Pelanggan</h3>
                <h1>0</h1>
            </div>

            <div class="card">
                <h3>Pesanan Hari Ini</h3>
                <h1>0</h1>
            </div>

            <div class="card">
                <h3>Pesanan Diproses</h3>
                <h1>0</h1>
            </div>

            <div class="card">
                <h3>Menunggu Pembayaran</h3>
                <h1>0</h1>
            </div>
        </div>
    </div>

</body>
</html>
