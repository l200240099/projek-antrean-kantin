<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class OrderController extends Controller
{
    // Proses menghitung total harga pesanan
    public function calculateTotal(Request $request)
    {
        // Validasi data pesanan
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $total = 0;
        $details = [];

        // Menghitung setiap menu yang dipilih
        foreach ($request->items as $item) {

            // Mengambil harga asli dari database
            $menu = Menu::findOrFail($item['menu_id']);

            $quantity = (int) $item['quantity'];
            $price = (float) $menu->price;

            // Menghitung subtotal
            $subtotal = $price * $quantity;

            // Menjumlahkan seluruh subtotal
            $total += $subtotal;

            // Menyimpan detail perhitungan
            $details[] = [
                'menu_name' => $menu->name,
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        // Mengirim hasil perhitungan
        return response()->json([
            'details' => $details,
            'total' => $total,
        ]);
    }
}
