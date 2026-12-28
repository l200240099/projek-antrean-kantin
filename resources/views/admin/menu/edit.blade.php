
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Kantin Kita</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff8ef;
            padding: 30px 15px;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        h1 {
            color: #a34e12;
        }

        label {
            display: block;
            margin-top: 17px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 7px;
        }

        .menu-image {
            width: 120px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 10px;
        }

        .button {
            margin-top: 22px;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .save {
            background: #2563eb;
            color: white;
        }

        .save:disabled {
            background: #aaa;
            cursor: not-allowed;
        }

        .back {
            background: #eee;
            color: #333;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Edit Menu</h1>
        <p>Ubah informasi menu Kantin Kita.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formEditMenu"
              action="{{ route('admin.menu.update', $menu->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label>Nama Menu</label>
            <input type="text"
                   name="nama_menu"
                   value="{{ old('nama_menu', $menu->nama_menu) }}"
                   required>

            <label>Harga</label>
            <input type="number"
                   name="harga"
                   value="{{ old('harga', $menu->harga) }}"
                   min="0"
                   step="100"
                   required>

            <label>Kategori</label>
            <select name="kategori" required>
                <option value="Makanan"
                    {{ old('kategori', $menu->kategori) == 'Makanan' ? 'selected' : '' }}>
                    Makanan
                </option>

                <option value="Minuman"
                    {{ old('kategori', $menu->kategori) == 'Minuman' ? 'selected' : '' }}>
                    Minuman
                </option>
            </select>

            <label>Gambar Menu Saat Ini</label>

            @if ($menu->gambar)
                <img
                    src="{{ asset('images/menu/' . $menu->gambar) }}"
                    alt="{{ $menu->nama_menu }}"
                    class="menu-image">
            @else
                <p>Belum ada gambar.</p>
            @endif

            <label>Ganti Gambar (Opsional)</label>
            <input type="file"
                   name="gambar"
                   accept=".jpg,.jpeg,.png,.webp">

            <button type="submit" class="button save" id="tombolSimpan">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.menu.index') }}" class="button back">
                Kembali
            </a>

        </form>

    </div>

    <script>
        document.getElementById('formEditMenu').addEventListener('submit', function () {
            const tombol = document.getElementById('tombolSimpan');
            tombol.disabled = true;
            tombol.textContent = 'Menyimpan...';
        });
    </script>

</body>
</html>
