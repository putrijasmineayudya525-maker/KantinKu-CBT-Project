<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();

        // Cari menu
        if ($request->filled('search')) {
            $query->where(
                'nama_menu',
                'like',
                '%'.$request->search.'%'
            );
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where(
                'kategori',
                $request->kategori
            );
        }

        $menus = $query->paginate(7);

        return view('admin.stok', compact('menus'));
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'jumlah_stok' => 'required|integer|min:1',
        ]);

        $menu = Menu::findOrFail($request->menu_id);

        $menu->stok += $request->jumlah_stok;

        $menu->save();

        return redirect()
            ->route('admin.stok')
            ->with('success', 'Stok berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);

        return view('admin.stok-edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'stok' => 'required|integer|min:0',
        ]);

        $stok = $request->stok;

        $menu->update([
            'stok' => $stok,
            'status' => $stok > 0 ? 'Tersedia' : 'Habis',
        ]);

        return redirect()
            ->route('admin.stok')
            ->with('success', 'Stok berhasil diperbarui.');
    }
}
