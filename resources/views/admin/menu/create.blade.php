
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Kantin Kita</title>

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
            background: #f59e0b;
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
            margin-top: 5px;
        }

        .error ul {
            padding-left: 20px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Tambah Menu</h1>
        <p>Masukkan informasi menu baru Kantin Kita.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formTambahMenu"
              action="{{ route('admin.menu.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <label>Nama Menu</label>
            <input
                type="text"
                name="nama_menu"
                value="{{ old('nama_menu') }}"
                required
            >

            <label>Harga</label>
            <input
                type="number"
                name="harga"
                value="{{ old('harga') }}"
                min="0"
                step="100"
                required
            >

            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">Pilih kategori</option>
                <option value="Makanan" {{ old('kategori') == 'Makanan' ? 'selected' : '' }}>
                    Makanan
                </option>
                <option value="Minuman" {{ old('kategori') == 'Minuman' ? 'selected' : '' }}>
                    Minuman
                </option>
            </select>

            <label>Gambar Menu</label>
            <input
                type="file"
                name="gambar"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <button type="submit" class="button save" id="tombolSimpan">
                Simpan Menu
            </button>

            <a href="{{ route('admin.menu.index') }}" class="button back">
                Kembali
            </a>

        </form>

    </div>

    <script>
        document.getElementById('formTambahMenu').addEventListener('submit', function () {
            const tombol = document.getElementById('tombolSimpan');

            tombol.disabled = true;
            tombol.textContent = 'Menyimpan...';
        });
    </script>

</body>
</html>
