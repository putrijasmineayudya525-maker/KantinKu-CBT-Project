@extends('layouts.app')

@section('title', 'Tambah Akun Petugas Kantin | KantinKu')

@section('content')
    <div class="flex min-h-screen bg-gray-50">
        @include('layouts.sidebar')

        <main class="min-w-0 flex-1 p-6 sm:p-8">
            <div class="mx-auto max-w-3xl">
                <a href="{{ route('admin.petugas-kantin.index') }}"
                    class="text-sm font-semibold text-[#4D8B31] hover:underline">
                    Kembali ke Akses Petugas
                </a>
                <h1 class="mt-3 text-3xl font-bold text-gray-900">Tambah Akun Petugas Kantin</h1>
                <p class="mt-2 text-gray-600">
                    Akun ini hanya memiliki akses kelola stok sampai pukul 00.00 WIB.
                </p>

                @error('capacity')
                    <p class="mt-5 rounded-xl bg-red-50 p-4 text-sm font-medium text-red-700" role="alert">
                        {{ $message }}
                    </p>
                @enderror

                <form action="{{ route('admin.petugas-kantin.store') }}" method="POST"
                    class="mt-6 space-y-5 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    @csrf
                    <div>
                        <label for="name" class="mb-1 block text-sm font-semibold text-gray-700">Nama petugas</label>
                        <input id="name" name="name" value="{{ old('name') }}" required maxlength="255"
                            autocomplete="name"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1 block text-sm font-semibold text-gray-700">Email untuk login</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            maxlength="255" autocomplete="email"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-semibold text-gray-700">Password sementara</label>
                        <input id="password" type="password" name="password" required minlength="8"
                            autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation"
                            class="mb-1 block text-sm font-semibold text-gray-700">Ulangi password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            minlength="8" autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                    </div>

                    <button type="submit"
                        class="rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white transition hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                        Buat Akun Petugas
                    </button>
                </form>
            </div>
        </main>
    </div>
@endsection
