<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    // Menampilkan daftar menu untuk admin
    public function index()
    {
        $menus = DB::table('menus')->get();

        return view('admin.menu.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create()
    {
        return view('admin.menu.create');
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|in:Makanan,Minuman',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $namaGambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' .
                Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('images/menu'), $namaGambar);
        }

        DB::table('menus')->insert([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'gambar' => $namaGambar,
            'tersedia' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $menu = DB::table('menus')->where('id', $id)->first();

        abort_if(!$menu, 404);

        return view('admin.menu.edit', compact('menu'));
    }

    // Menyimpan perubahan menu
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|in:Makanan,Minuman',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $menu = DB::table('menus')->where('id', $id)->first();

        abort_if(!$menu, 404);

        $namaGambar = $menu->gambar;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaGambar = time() . '_' .
                Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('images/menu'), $namaGambar);
        }

        DB::table('menus')->where('id', $id)->update([
            'nama_menu' => $request->nama_menu,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'gambar' => $namaGambar,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu berhasil diperbarui!');
    }

    // Menghapus menu
    public function destroy($id) {
    DB::table('menus')->where('id', $id)->update([
        'tersedia' => false,
        'updated_at' => now(),
    ]);
    return redirect()->route('admin.menu.index')
        ->with('success', 'Menu berhasil dinonaktifkan!');
}
// Mengaktifkan kembali menu
public function activate($id)
{
    DB::table('menus')->where('id', $id)->update([
        'tersedia' => true,
        'updated_at' => now(),
    ]);

    return redirect()->route('admin.menu.index')
        ->with('success', 'Menu berhasil diaktifkan kembali!');
}
// Menghapus menu secara permanen
public function forceDelete($id)
{
    $menu = DB::table('menus')
        ->where('id', $id)
        ->first();

    abort_if(!$menu, 404);

    // Memeriksa apakah menu pernah digunakan dalam pesanan
    $pernahDipesan = DB::table('order_details')
        ->where('menu_id', $id)
        ->exists();

    if ($pernahDipesan) {
        return redirect()
            ->route('admin.menu.index')
            ->with('error', 'Menu tidak dapat dihapus karena sudah memiliki riwayat pesanan. Silakan nonaktifkan menu.');
    }

    // Menghapus data menu
    DB::table('menus')
        ->where('id', $id)
        ->delete();

    // Menghapus file gambar jika tersedia
    if ($menu->gambar) {
        $path = public_path('images/menu/' . basename($menu->gambar));

        if (file_exists($path)) {
            unlink($path);
        }
    }

    return redirect()
        ->route('admin.menu.index')
        ->with('success', 'Menu berhasil dihapus secara permanen!');
}
}
