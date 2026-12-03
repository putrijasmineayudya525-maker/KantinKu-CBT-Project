@extends('layouts.app')

@section('title', 'KantinKu - Login')

@section('content')

    <!-- NAVBAR HEADER -->
    <nav class="bg-white border-b border-gray-100 py-4 px-8 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <span class="text-2xl font-bold text-amber-500">KantinKu</span>
        </div>
        <div class="flex space-x-8 text-sm font-semibold text-gray-500">
            <a href="/" class="hover:text-amber-500 transition">Home</a>
            <a href="{{ route('login') }}" class="text-gray-900 border-b-2 border-amber-500 pb-1">Login</a>
            <a href="{{ route('register') }}" class="hover:text-amber-500 transition">Register</a>
        </div>
    </nav>

    <!-- CONTENT WRAPPER -->
    <div class="max-w-xl mx-auto px-4 py-8 relative">

        <!-- CARD FORM LOGIN -->
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-cyan-100 space-y-6">

            <div class="text-center space-y-1">
                <h1 class="text-2xl font-bold text-gray-900">Masuk Akun</h1>
                <p class="text-xs text-gray-400">Masukkan akun kamu untuk melanjutkan</p>
            </div>

            <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
    @csrf
    
    <!-- Input form login milikmu -->

                <!-- Username / Email -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-800">Username atau Email</label>
                    <input type="text" name="login" placeholder="Masukkan username atau email"
                        class="w-full px-4 py-2.5 bg-gray-100 rounded-xl text-sm border border-gray-200 focus:outline-none focus:ring-2 focus:ring-amber-400 transition placeholder-gray-400">
                </div>

                <!-- Password -->
                <div class="space-y-1">
                    <label class="block text-xs font-bold text-gray-800">Password</label>
                    <div class="relative">
                        <input type="password" id="passwordInput" name="password" placeholder="Masukkan password"
                            class="w-full px-4 py-2.5 bg-gray-100 rounded-xl text-sm border border-gray-200 focus:outline-none focus:ring-2 focus:ring-amber-400 transition placeholder-gray-400 pr-10">
                        <button type="button" onclick="togglePassword()"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="absolute right-3 top-2.5 text-gray-500 hover:text-gray-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                                <circle cx="12" cy="12" r="2.5" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-4">
                    <button type="submit"
                        class="w-full py-3 bg-amber-400 hover:bg-amber-500 text-white font-bold rounded-2xl shadow transition transform active:scale-[0.99]">
                        Masuk
                    </button>
                </div>

                <!-- Link Register -->
                <div class="text-center pt-2">
                    <p class="text-xs font-bold text-gray-800">
                        Belum punya akun? <a href="/register" class="text-blue-500 hover:underline">Daftar di sini</a>
                    </p>
                </div>

            </form>

        </div>

    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

@endsection