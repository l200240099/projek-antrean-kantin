<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan - Kantin Kita</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        h2 { text-align: center; color: #172554; }
        p { text-align: center; color: #777; }
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 18px;
        }
        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #172554;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        a {
            color: #e87928;
            text-decoration: none;
            font-weight: bold;
        }
        .link { text-align: center; margin-top: 20px; }
        .error, .success {
            padding: 10px;
            border-radius: 7px;
            margin-bottom: 15px;
        }
        .error { background: #fee2e2; color: #b91c1c; }
        .success { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
<div class="container">
    <h2>Kantin Kita</h2>
    <p>Login untuk mulai memesan makanan</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('pelanggan.login.process') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password"
            placeholder="Masukkan password" required>

        <button type="submit">Login</button>
    </form>

    <div class="link">
        Belum punya akun?
        <a href="{{ route('pelanggan.register') }}">Daftar sekarang</a>
    </div>

    <div class="link">
        <a href="{{ route('menu.index') }}">Kembali ke menu</a>
    </div>
</div>
</body>
</html>
