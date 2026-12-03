<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Menu;
use App\Models\OperatingHour;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $isAuthenticated = Auth::check();
        $menusQuery = $this->menusWithReviewSummary();
        $menus = $isAuthenticated ? $menusQuery->get() : $menusQuery->take(6)->get();

        $menuBaruQuery = $this->menusWithReviewSummary()->where('is_new', true);
        $menuTerlarisQuery = $this->menusWithReviewSummary()
            ->where('jumlah_terjual', '>', 0)
            ->orderByDesc('jumlah_terjual')
            ->take(3);

        if (! $isAuthenticated) {
            $menuBaruQuery->take(3);
        }

        $menuBaru = $menuBaruQuery->get();
        $menuTerlaris = $menuTerlarisQuery->get();
        $today = now();
        $todaySchedule = OperatingHour::query()
            ->where('day_of_week', $today->dayOfWeekIso)
            ->first();
        $isOpenNow = $todaySchedule?->isOpenAt($today) ?? false;
        $announcements = Announcement::query()
            ->where('is_active', true)
            ->latest()
            ->get();
        $favoriteMenuIds = $isAuthenticated
            ? Auth::user()->favoriteMenus()->pluck('menus.id')->all()
            : [];

        return view('home.index', compact(
            'menus',
            'menuBaru',
            'menuTerlaris',
            'todaySchedule',
            'isOpenNow',
            'announcements',
            'favoriteMenuIds',
        ));
    }

    public function semua(): View
    {
        $menus = $this->menusWithReviewSummary()->get();
        $menuTerlaris = $this->menusWithReviewSummary()
            ->where('jumlah_terjual', '>', 0)
            ->orderByDesc('jumlah_terjual')
            ->take(3)
            ->get();
        $favoriteMenuIds = Auth::user()->favoriteMenus()->pluck('menus.id')->all();

        return view('home.semua', compact('menus', 'menuTerlaris', 'favoriteMenuIds'));
    }

    private function menusWithReviewSummary(): Builder
    {
        return Menu::query()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');
    }
}
