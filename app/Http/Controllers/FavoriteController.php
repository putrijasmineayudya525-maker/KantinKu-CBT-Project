<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Request $request, Menu $menu): RedirectResponse
    {
        $request->user()->favoriteMenus()->syncWithoutDetaching([$menu->id]);

        return back()->with('success', 'Menu ditambahkan ke favorit.');
    }

    public function destroy(Request $request, Menu $menu): RedirectResponse
    {
        $request->user()->favoriteMenus()->detach($menu->id);

        return back()->with('success', 'Menu dihapus dari favorit.');
    }
}
