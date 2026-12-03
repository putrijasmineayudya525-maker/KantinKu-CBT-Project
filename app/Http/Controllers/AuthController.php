<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // PROSES REGISTER
    public function registerProcess(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email|ends_with:@smkwikrama.sch.id',
            'password' => 'required|min:6',
        ], [
            'email.ends_with' => 'Siswa wajib menggunakan email sekolah @smkwikrama.sch.id!',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }

    // PROSES LOGIN
    public function loginProcess(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $fieldType = filter_var($request->login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $credentials = [
            $fieldType => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Jika Admin, arahkan ke Dashboard Admin
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Jika Siswa, arahkan ke Halaman Siswa
            if ($user->role === 'siswa') {
                if ($user->hasActiveTemporaryAdminAccess()) {
                    return redirect()->route('admin.stok');
                }

                return redirect('/');
            }

            Auth::logout();

            return back()->withErrors([
                'login' => 'Role akun tidak dikenali!',
            ]);
        }

        return back()->withErrors([
            'login' => 'Username/Email atau Password salah!',
        ]);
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
