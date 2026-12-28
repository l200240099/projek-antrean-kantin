
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Admin Kantin</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
        }

        .btn-add {
            background: #2563eb;
        }

        .btn-edit {
            background: #eab308;
        }

        .btn-delete {
            background: #dc2626;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .empty {
            text-align: center;
            color: #64748b;
        }

        .actions {
            display: flex;
            gap: 8px;
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h3>Admin Antrean Kantin</h3>

        <a href="{{ route('admin.dashboard') }}"
           style="color:white;text-decoration:none;">
            Dashboard
        </a>
    </div>

    <div class="container">

        <div class="header">
            <div>
                <h2>Data Pelanggan</h2>
                <p>Kelola data pelanggan kantin.</p>
            </div>

            <a href="{{ route('admin.pelanggan.create') }}"
               class="btn btn-add">
                + Tambah Pelanggan
            </a>
        </div>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-box">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pelanggan as $index => $item)
                        <tr>
                            <td>
                                {{ $pelanggan->firstItem() + $index }}
                            </td>

                            <td>{{ $item->name }}</td>

                            <td>{{ $item->email }}</td>

                            <td>
                                {{ $item->created_at->format('d-m-Y') }}
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('admin.pelanggan.edit', $item->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.pelanggan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            <div style="margin-top:20px;">
                {{ $pelanggan->links() }}
            </div>

        </div>

    </div>

</body>
</html>
