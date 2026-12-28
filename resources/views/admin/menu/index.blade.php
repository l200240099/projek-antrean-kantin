
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Kantin Kita</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #fffaf3;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .description {
            color: #777;
            margin-bottom: 25px;
        }

        .add-button {
            display: inline-block;
            padding: 11px 18px;
            margin-bottom: 20px;
            background: #f59e0b;
            color: #1e3a8a;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.2s;
        }

        .add-button:hover {
            background: #d97706;
            color: white;
        }

        .table-wrapper {
            overflow-x: auto;
            background: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #1e3a8a;
            color: white;
        }

        .menu-image {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 7px;
        }

        .edit-button,
        .delete-button,
        .permanent-delete-button {
            background: #dc2626;
            padding: 7px 11px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 13px;
            margin: 2px;
        }

        .permanent-delete-button:hover {
            background: #991b1b;
        }
        .activate-button {
            padding: 7px 11px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            display: inline-block;
            margin: 2px;
        }

        .edit-button {
            background: #1e3a8a;
        }

        .edit-button:hover {
            background: #172e6e;
        }

        .delete-button {
            background: #d97706;
        }

        .delete-button:hover {
            background: #b45309;
        }

        .activate-button {
            background: #f59e0b;
            color: #1e3a8a;
            font-weight: bold;
        }

        .activate-button:hover {
            background: #d97706;
            color: white;
        }

        .status-aktif {
            color: #15803d;
            font-weight: bold;
        }

        .status-nonaktif {
            color: #dc2626;
            font-weight: bold;
        }

        .success {
            padding: 12px;
            margin-bottom: 18px;
            background: #dcfce7;
            color: #166534;
            border-radius: 7px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .table-wrapper {
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Kelola Menu</h1>
        <p class="description">
            Halaman untuk mengelola menu makanan dan minuman Kantin Kita.
        </p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="padding:12px; margin-bottom:18px; background:#fee2e2; color:#991b1b; border-radius:7px;">
                {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('admin.menu.create') }}" class="add-button">
            + Tambah Menu
        </a>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                @if ($menu->gambar)
                                    <img
                                        src="{{ asset('images/menu/' . $menu->gambar) }}"
                                        alt="{{ $menu->nama_menu }}"
                                        class="menu-image"
                                    >
                                @else
                                    Tidak ada gambar
                                @endif
                            </td>

                            <td>{{ $menu->nama_menu }}</td>

                            <td>
                                Rp{{ number_format($menu->harga, 0, ',', '.') }}
                            </td>

                            <td>{{ $menu->kategori }}</td>

                            <td>
                                @if ($menu->tersedia)
                                    <span class="status-aktif">Aktif</span>
                                @else
                                    <span class="status-nonaktif">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.menu.edit', $menu->id) }}"
                                    class="edit-button"
                                >
                                    Edit
                                </a>

                                @if ($menu->tersedia)
                                    <form
                                        action="{{ route('admin.menu.destroy', $menu->id) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menonaktifkan menu ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-button">
                                            Nonaktifkan
                                        </button>
                                    </form>
                                @else
                                    <form
                                        action="{{ route('admin.menu.activate', $menu->id) }}"
                                        method="POST"
                                        style="display:inline;"
                                        onsubmit="return confirm('Aktifkan kembali menu ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="activate-button">
                                            Aktifkan
                                        </button>
                                    </form>
                                @endif
                                <form
                                    action="{{ route('admin.menu.forceDelete', $menu->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus menu ini secara permanen? Tindakan ini tidak dapat dibatalkan.')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="permanent-delete-button">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                Belum ada menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
