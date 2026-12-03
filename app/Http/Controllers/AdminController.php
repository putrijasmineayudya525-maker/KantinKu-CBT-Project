<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();

        $totalPengguna = User::where('role', 'siswa')->count();

        $stokMenipis = Menu::where('stok', '<=', 5)
            ->where('status', 'Tersedia')
            ->count();

        $daftarStokMenipis = Menu::where('stok', '<=', 5)
            ->where('status', 'Tersedia')
            ->get();

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalPengguna',
            'stokMenipis',
            'daftarStokMenipis'
        ));
    }
}
