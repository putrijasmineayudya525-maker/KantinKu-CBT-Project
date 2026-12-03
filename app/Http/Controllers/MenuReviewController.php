<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MenuReviewController extends Controller
{
    public function store(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $request->user()->reviews()->updateOrCreate(
            ['menu_id' => $menu->id],
            $validated,
        );

        return redirect()->route('menu.detail', $menu)->with('success', 'Ulasan berhasil disimpan.');
    }

    public function update(Request $request, MenuReview $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $review->update($validated);

        return redirect()->route('menu.detail', $review->menu_id)->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Request $request, MenuReview $review): RedirectResponse
    {
        abort_unless($review->user_id === $request->user()->id, 403);

        $menuId = $review->menu_id;
        $review->delete();

        return redirect()->route('menu.detail', $menuId)->with('success', 'Ulasan berhasil dihapus.');
    }
}
