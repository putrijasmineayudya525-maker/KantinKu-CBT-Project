<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();

        // Cari menu
        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%'.$request->search.'%');
        }

        // Filter kategori
        if ($request->filled('kategori') && $request->kategori != 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        $menus = $query->paginate(7)->withQueryString();

        return view('admin.menu', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|min:3',
            'kategori' => 'required|in:Makanan,Minuman',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:Tersedia,Habis',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_new' => 'required|boolean',
        ]);

        Menu::create([
            'nama_menu' => $request->nama_menu,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi,
            'is_new' => $request->is_new,
            'foto' => $request->hasFile('foto') ? $request->file('foto')->store('menus', 'public') : null,
        ]);

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        return view('admin.menu-edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'nama_menu' => 'required|min:3',
            'kategori' => 'required|in:Makanan,Minuman',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'jumlah_terjual' => 'required|integer|min:0',
            'status' => 'required|in:Tersedia,Habis',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_new' => 'required|boolean',
        ]);

        $foto = $menu->foto;

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
                Storage::disk('public')->delete($menu->foto);
            }

            // Simpan foto baru
            $foto = $request->file('foto')->store('menus', 'public');
        }

        $menu->update([
            'nama_menu' => $request->nama_menu,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'jumlah_terjual' => $request->jumlah_terjual,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi,
            'is_new' => $request->is_new,
            'foto' => $foto,
        ]);

        return redirect()->route('admin.menu')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        $menu->delete();

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
