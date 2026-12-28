<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\QueueNumberGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function create()
    {
        if (auth()->user()->role !== 'pelanggan') {
    abort(403, 'Hanya pelanggan yang dapat membuat pesanan.');
    }
    // Mengambil data keranjang dari form checkout.
    // Mendukung nama field items maupun items_json.

        return view('orders.create');
    }

    public function store(Request $request, QueueNumberGenerator $queueGenerator)
    {

            abort(403, 'Hanya pelanggan yang dapat membuat pesanan.');
        }

        // Mengambil data keranjang dari form checkout.

        // Mengambil data keranjang dari form checkout.
        // Mendukung nama field items maupun items_json.
        $rawItems = $request->input(
            'items_json',
            $request->input('items')
        );

        // Mengubah JSON menjadi array.
        if (is_string($rawItems)) {
            $items = json_decode($rawItems, true);

            if (!is_array($items)) {
                throw ValidationException::withMessages([
                    'items' => 'Data keranjang tidak valid. Silakan ulangi checkout.',
                ]);
            }
        } elseif (is_array($rawItems)) {
            $items = $rawItems;
        } else {
            $items = [];
        }

        // Memastikan field items berbentuk array.
        $request->merge([
            'itif (auth()->user()->role !== 'pelanggan') {ems' => $items,
        ]);

        // Validasi data pesanan.
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'payment_method' => [
                'required',
                Rule::in(['tunai', 'transfer_bank', 'qris']),
            ],
        ], [
            'items.required' => 'Keranjang pesanan masih kosong.',
            'items.array' => 'Format data keranjang tidak sesuai.',
            'items.min' => 'Tambahkan menu sebelum checkout.',
            'items.*.id.required' => 'Data menu tidak valid.',
            'items.*.quantity.required' => 'Jumlah pesanan tidak valid.',
            'payment_method.required' => 'Silakan pilih metode pembayaran.',
        ]);

        // Menyimpan pesanan ke database.
        $order = DB::transaction(function () use ($validated, $queueGenerator) {

            $total = 0;
            $details = [];

            foreach ($validated['items'] as $item) {

                $menu = DB::table('menus')
                    ->where('id', $item['id'])
                    ->where('tersedia', true)
                    ->first();

                if (!$menu) {
                    throw ValidationException::withMessages([
                        'items' => 'Ada menu yang sudah tidak tersedia. Silakan periksa keranjang.',
                    ]);
                }

                $price = (float) $menu->harga;
                $quantity = (int) $item['quantity'];
                $subtotal = $price * $quantity;

                $total += $subtotal;

                $details[] = [
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->nama_menu,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $total,
                'order_status' => 'menunggu',
                'queue_number' => $queueGenerator->generate(),
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'belum_dibayar',
            ]);

            foreach ($details as $detail) {
                $order->orderDetails()->create($detail);
            }

            return $order;
        });

        // Mengarahkan pelanggan ke halaman detail pesanan.
        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }


    public function simulatePayment(Order $order)
    {
        // Memastikan pesanan milik pelanggan yang sedang login.
        abort_unless(
            auth()->user()->role === 'pelanggan' &&
            (int) $order->user_id === (int) auth()->id(),
            403
        );

        // Simulasi hanya berlaku untuk pembayaran QRIS.
        if ($order->payment_method !== 'qris') {
            return redirect()
                ->route('orders.show', $order->id)
                ->with('error', 'Simulasi hanya tersedia untuk pembayaran QRIS.');
        }

        // Tidak boleh membayar ulang pesanan yang sudah berhasil.
        if ($order->payment_status === 'berhasil') {
            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Pesanan ini sudah dibayar.');
        }

        if ($order->payment_status !== 'belum_dibayar') {
            return redirect()
                ->route('orders.show', $order->id)
                ->with('error', 'Status pembayaran tidak dapat disimulasikan.');
        }

        // Mengubah status pembayaran.
        $order->payment_status = 'berhasil';
        $order->save();

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Simulasi pembayaran QRIS berhasil!');
    }

    public function show(Order $order)
    {
        abort_unless(
            auth()->user()->role === 'pelanggan' &&
            (int) $order->user_id === (int) auth()->id(),
            403
        );

        $order->load('orderDetails');

        return view('orders.show', compact('order'));
    }
}

ini coba ubah kamu yg mana?
