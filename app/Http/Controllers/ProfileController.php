<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->loadCount(['favoriteMenus', 'reviews']);
        $favorites = $user->favoriteMenus()
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->get();

        return view('profile.show', compact('user', 'favorites'));
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $emailRules = ['required', 'email', Rule::unique('users')->ignore($user)];

        if ($user->role === 'siswa') {
            $emailRules[] = 'ends_with:@smkwikrama.sch.id';
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user)],
            'email' => $emailRules,
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldAvatar = $user->avatar;
        $avatar = $request->file('avatar');
        unset($validated['avatar']);

        if ($avatar !== null) {
            $avatarPath = $avatar->store('avatars', 'public');

            if ($avatarPath === false) {
                throw new RuntimeException('Avatar gagal disimpan.');
            }

            $validated['avatar'] = $avatarPath;
        }

        $user->update($validated);

        if ($avatar !== null && $oldAvatar !== null && ! Storage::disk('public')->delete($oldAvatar)) {
            logger()->warning('Avatar lama gagal dihapus.', ['user_id' => $user->id, 'avatar' => $oldAvatar]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }
}
