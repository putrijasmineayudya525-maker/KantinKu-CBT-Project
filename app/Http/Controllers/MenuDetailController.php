<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuDetailController extends Controller
{
    public function show(Request $request, Menu $menu): View
    {
        $menu->loadCount('reviews')->loadAvg('reviews', 'rating');
        $reviews = $menu->reviews()->with('user')->latest()->paginate(10);
        $userReview = $request->user()
            ? $menu->reviews()->whereBelongsTo($request->user())->first()
            : null;
        $favoriteMenuIds = $request->user()
            ? $request->user()->favoriteMenus()->pluck('menus.id')->all()
            : [];

        return view('home.menu-detail', [
            'menu' => $menu,
            'reviews' => $reviews,
            'userReview' => $userReview,
            'favoriteMenuIds' => $favoriteMenuIds,
        ]);
    }
}
