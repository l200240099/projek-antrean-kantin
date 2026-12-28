<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AntreanController extends Controller
{
    // Menampilkan daftar antrean dan pesanan
    public function index()
    {
        $pesanan = Order::with(['user', 'orderDetails'])
            ->latest()
            ->paginate(10);

        $totalPesanan = Order::count();

        $menungguPembayaran = Order::whereIn(
        'payment_status',
        ['belum_dibayar', 'menunggu_verifikasi']
        )->count();

        $pesananDiproses = Order::where(
            'order_status', 'diproses'
        )->count();

        $pesananSelesai = Order::where(
            'order_status', 'selesai'
        )->count();

        return view('admin.antrean.index', compact(
            'pesanan',
            'totalPesanan',
            'menungguPembayaran',
            'pesananDiproses',
            'pesananSelesai'
        ));
    }

    // Memperbarui status pembayaran
    public function updatePembayaran(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:belum_dibayar,menunggu_verifikasi,berhasil,gagal',
        ]);

        $pesanan = Order::findOrFail($id);

        $pesanan->update([
            'payment_status' => $request->payment_status,
        ]);

        return redirect()
            ->route('admin.antrean.index')
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }


    // Memperbarui status pesanan 
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:menunggu,diproses,selesai,dibatalkan',
        ]);

        $pesanan = Order::findOrFail($id);

        if (
            in_array($request->order_status, ['diproses', 'selesai'])
            && $pesanan->payment_status !== 'berhasil'
        ) {
            return redirect()
                ->route('admin.antrean.index')
                ->with('error', 'Pembayaran belum berhasil. Pesanan belum bisa diproses.');
        }

        $pesanan->update([
            'order_status' => $request->order_status,
        ]);

        return redirect()
            ->route('admin.antrean.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}