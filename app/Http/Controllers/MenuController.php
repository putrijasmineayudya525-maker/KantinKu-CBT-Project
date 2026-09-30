<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        // Mengambil semua data menu dari database
        $menus = Menu::all();

        // Menampilkan halaman welcome sambil membawa data $menus
        return view('welcome', compact('menus'));
    }
}