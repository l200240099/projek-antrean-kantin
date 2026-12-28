
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Antrean - Admin Kantin</title>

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

        .navbar a {
            color: white;
            text-decoration: none;
        }

        .container {
            padding: 30px;
        }

        .header {
            margin-bottom: 25px;
        }

        .header p {
            color: #64748b;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .card p {
            color: #64748b;
            margin: 0 0 12px;
        }

        .card h2 {
            color: #1e3a8a;
            margin: 0;
            font-size: 30px;
        }

        .table-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1050px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        th {
            background: #eff6ff;
            color: #1e3a8a;
        }

        .queue {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
        }

        .menu-list {
            line-height: 1.7;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            background: #e2e8f0;
            color: #334155;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .warning {
            background: #fef3c7;
            color: #92400e;
        }

        .danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .info {
            background: #dbeafe;
            color: #1e40af;
        }

        select {
            width: 100%;
            padding: 9px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            margin-bottom: 8px;
        }

        button {
            width: 100%;
            padding: 9px;
            border: none;
            border-radius: 5px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .action-form {
            margin-bottom: 12px;
            min-width: 145px;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 30px;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 900px) {
            .summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 500px) {
            .summary {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h3>Admin Antrean Kantin</h3>

        <a href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>
    </div>

    <div class="container">

        <div class="header">
            <h2>Manajemen Antrean</h2>
            <p>Kelola antrean, pesanan, dan pembayaran pelanggan.</p>
        </div>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert" style="background:#fee2e2;color:#991b1b;">
                {{ session('error') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert" style="background:#fee2e2;color:#991b1b;">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Ringkasan Pesanan -->

        <div class="summary">

            <div class="card">
                <p>Total Pesanan</p>
                <h2>{{ $totalPesanan }}</h2>
            </div>

            <div class="card">
                <p>Menunggu Pembayaran</p>
                <h2>{{ $menungguPembayaran }}</h2>
            </div>

            <div class="card">
                <p>Pesanan Diproses</p>
                <h2>{{ $pesananDiproses }}</h2>
            </div>

            <div class="card">
                <p>Pesanan Selesai</p>
                <h2>{{ $pesananSelesai }}</h2>
            </div>

        </div>

        <!-- Tabel Antrean -->

        <div class="table-box">

            <h3>Daftar Antrean dan Pesanan</h3>

            <table>

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Antrean</th>
                        <th>Pelanggan</th>
                        <th>Detail Pesanan</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pesanan as $index => $item)

                        <tr>

                            <td>
                                {{ $pesanan->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="queue">
                                    {{ $item->queue_number ?? 'Belum ada' }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ $item->user?->name ?? 'Pelanggan tidak ditemukan' }}
                                </strong>
                                <br>
                                <small>
                                    {{ $item->created_at?->format('d-m-Y H:i') }}
                                </small>
                            </td>

                            <td>
                                <div class="menu-list">
                                    @forelse($item->orderDetails as $detail)
                                        {{ $detail->menu_name }}
                                        ({{ $detail->quantity }}x)
                                        <br>
                                    @empty
                                        Belum ada detail pesanan.
                                    @endforelse
                                </div>
                            </td>

                            <td>
                                Rp {{ number_format($item->total_price, 0, ',', '.') }}
                            </td>

                            <td>
                                <strong>
                                    {{ strtoupper($item->payment_method ?? 'Belum dipilih') }}
                                </strong>
                                <br><br>

                                @php
                                    $paymentClass = match($item->payment_status) {
                                        'berhasil' => 'success',
                                        'gagal' => 'danger',
                                        'menunggu_verifikasi' => 'info',
                                        default => 'warning'
                                    };
                                @endphp

                                <span class="status {{ $paymentClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->payment_status ?? 'belum_dibayar')) }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $orderClass = match($item->order_status) {
                                        'selesai' => 'success',
                                        'dibatalkan' => 'danger',
                                        'diproses' => 'info',
                                        default => 'warning'
                                    };
                                @endphp

                                <span class="status {{ $orderClass }}">
                                    {{ ucfirst($item->order_status) }}
                                </span>
                            </td>

                            <td>

                                <!-- Form Pembayaran -->

                                <form
                                    class="action-form"
                                    action="{{ route('admin.antrean.pembayaran', $item->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <select name="payment_status" required>
                                        <option value="belum_dibayar"
                                            @selected($item->payment_status == 'belum_dibayar')>
                                            Belum Dibayar
                                        </option>

                                        <option value="menunggu_verifikasi"
                                            @selected($item->payment_status == 'menunggu_verifikasi')>
                                            Menunggu Verifikasi
                                        </option>

                                        <option value="berhasil"
                                            @selected($item->payment_status == 'berhasil')>
                                            Berhasil
                                        </option>

                                        <option value="gagal"
                                            @selected($item->payment_status == 'gagal')>
                                            Gagal
                                        </option>
                                    </select>

                                    <button type="submit">
                                        Update Pembayaran
                                    </button>

                                </form>

                                <!-- Form Status Pesanan -->

                                <form
                                    class="action-form"
                                    action="{{ route('admin.antrean.status', $item->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('PUT')

                                    <select name="order_status" required>
                                        <option value="menunggu"
                                            @selected($item->order_status == 'menunggu')>
                                            Menunggu
                                        </option>

                                        <option value="diproses"
                                            @selected($item->order_status == 'diproses')>
                                            Diproses
                                        </option>

                                        <option value="selesai"
                                            @selected($item->order_status == 'selesai')>
                                            Selesai
                                        </option>

                                        <option value="dibatalkan"
                                            @selected($item->order_status == 'dibatalkan')>
                                            Dibatalkan
                                        </option>
                                    </select>

                                    <button type="submit">
                                        Update Pesanan
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="pagination">
                {{ $pesanan->links() }}
            </div>

        </div>

    </div>

</body>
</html>
