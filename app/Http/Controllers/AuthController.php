<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // PROSES REGISTER (Simpan ke DB -> Langsung ke Home)
    public function registerProcess(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // Validasi email siswa Wikrama
        if (!str_ends_with($request->email, '@smkwikrama.sch.id')) {
            return back()->withErrors(['email' => 'Siswa wajib menggunakan email @smkwikrama.sch.id!'])->withInput();
        }

        // 1. Simpan data ke Database (Password di-hash acak)
        $user = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'siswa',
        ]);

        // 2. Auto-login akun yang baru didaftarkan
        Auth::login($user);
        $request->session()->regenerate();

        // 3. Langsung lempar balik ke Halaman Home
        return redirect('/');
    }

    // PROSES LOGIN
    public function loginProcess(Request $request)
    {
        $request->validate([
            'login'    => 'required',
            'password' => 'required',
        ]);

        $fieldType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $fieldType => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Jika yang login ternyata Admin, cegah masuk ke area siswa
            if ($user->role === 'admin') {
                Auth::logout();
                return back()->withErrors(['login' => 'Akun Admin tidak diizinkan masuk dari sini!']);
            }

            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors(['login' => 'Username/Email atau Password salah!']);
    }

    // PROSES LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}