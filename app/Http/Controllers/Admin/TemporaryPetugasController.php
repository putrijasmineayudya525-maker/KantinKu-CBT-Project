<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemporaryAdminAccess;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TemporaryPetugasController extends Controller
{
    public function index(): View
    {
        $now = now();

        return view('admin.petugas-kantin.index', [
            'accesses' => TemporaryAdminAccess::query()
                ->with('user')
                ->latest()
                ->paginate(15),
            'activeCount' => TemporaryAdminAccess::query()
                ->where('expires_at', '>', $now)
                ->count(),
            'now' => $now,
        ]);
    }

    public function create(): RedirectResponse|View
    {
        $activeAccessCount = TemporaryAdminAccess::query()
            ->where('expires_at', '>', now())
            ->count();

        if ($activeAccessCount >= 2) {
            return redirect()->route('admin.petugas-kantin.index')
                ->with('warning', 'Batas dua akun petugas aktif sudah tercapai.');
        }

        return view('admin.petugas-kantin.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            User::query()
                ->where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->firstOrFail();

            $now = now();
            $activeAccessCount = TemporaryAdminAccess::query()
                ->where('expires_at', '>', $now)
                ->count();

            if ($activeAccessCount >= 2) {
                throw ValidationException::withMessages([
                    'capacity' => 'Maksimal hanya dua akun petugas kantin yang aktif.',
                ]);
            }

            $user = User::create([
                'name' => $validated['name'],
                'username' => (string) Str::uuid(),
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'siswa',
            ]);

            TemporaryAdminAccess::create([
                'user_id' => $user->id,
                'granted_by' => $request->user()->id,
                'expires_at' => CarbonImmutable::now('Asia/Jakarta')
                    ->startOfDay()
                    ->addDay()
                    ->utc(),
            ]);
        });

        return redirect()->route('admin.petugas-kantin.index')
            ->with('success', 'Akun petugas berhasil dibuat. Akses stok berakhir tengah malam.');
    }

    public function destroy(TemporaryAdminAccess $access): RedirectResponse
    {
        $access->update(['expires_at' => now()]);

        return redirect()->route('admin.petugas-kantin.index')
            ->with('success', 'Akses admin petugas berhasil dicabut. Akunnya tetap dapat digunakan sebagai siswa.');
    }
}
