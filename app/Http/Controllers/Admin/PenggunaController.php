<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        // =========================
        // ADMIN
        // =========================
        $adminQuery = User::where(
            'email',
            'like',
            '%@admin.sch.id'
        );

        // Search Admin
        if ($request->filled('search')) {
            $adminQuery->where(function ($q) use ($request) {
                $q->where(
                    'name',
                    'like',
                    '%'.$request->search.'%'
                )
                    ->orWhere(
                        'email',
                        'like',
                        '%'.$request->search.'%'
                    )
                    ->orWhere(
                        'username',
                        'like',
                        '%'.$request->search.'%'
                    );
            });
        }

        $admins = $adminQuery->get();

        // =========================
        // SISWA
        // =========================
        $siswaQuery = User::where(
            'email',
            'like',
            '%@smkwikrama.sch.id'
        );

        // Search Siswa
        if ($request->filled('search')) {
            $siswaQuery->where(function ($q) use ($request) {
                $q->where(
                    'name',
                    'like',
                    '%'.$request->search.'%'
                )
                    ->orWhere(
                        'email',
                        'like',
                        '%'.$request->search.'%'
                    )
                    ->orWhere(
                        'username',
                        'like',
                        '%'.$request->search.'%'
                    );
            });
        }

        $siswas = $siswaQuery->get();

        // Kirim data ke Blade
        return view('admin.pengguna', compact(
            'admins',
            'siswas'
        ));
    }
}
