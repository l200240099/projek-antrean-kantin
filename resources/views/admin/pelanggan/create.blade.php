
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan - Admin Kantin</title>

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
            padding: 20px 30px;
        }

        .container {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        h2 {
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        .btn {
            padding: 12px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-save {
            background: #2563eb;
            color: white;
        }

        .btn-back {
            background: #64748b;
            color: white;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h3>Admin Antrean Kantin</h3>
    </div>

    <div class="container">

        <h2>Tambah Pelanggan</h2>
        <p>Masukkan informasi pelanggan baru.</p>

        <form action="{{ route('admin.pelanggan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama pelanggan">

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com">

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter">

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-save">
                Simpan Pelanggan
            </button>

            <a href="{{ route('admin.pelanggan.index') }}"
                class="btn btn-back">
                Kembali
            </a>

        </form>

    </div>

</body>
</html>
