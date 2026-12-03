@extends('layouts.app')

@section('title', 'Profil Saya | KantinKu')

@section('content')
    @include('layouts.navbar')

    <main class="mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <p class="rounded-xl bg-green-50 p-4 text-sm font-medium text-green-800" role="status">
                {{ session('success') }}
            </p>
        @endif

        <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                @if ($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar {{ $user->name }}"
                        class="h-24 w-24 rounded-full object-cover ring-4 ring-[#f1f6ee]">
                @else
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-[#f1f6ee] text-3xl font-bold text-[#4D8B31]"
                        aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-[#4D8B31]">Profil {{ $user->role }}</p>
                    <h1 class="mt-1 text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="mt-1 text-gray-600">{{ $user->email }}</p>
                </div>
                <div class="flex flex-wrap gap-3 sm:ml-auto">
                    <div class="rounded-xl bg-[#f1f6ee] px-4 py-3 text-center">
                        <p class="text-xl font-bold text-[#4D8B31]">{{ $user->favorite_menus_count }}</p>
                        <p class="text-xs text-gray-600">Favorit</p>
                    </div>
                    <div class="rounded-xl bg-[#f1f6ee] px-4 py-3 text-center">
                        <p class="text-xl font-bold text-[#4D8B31]">{{ $user->reviews_count }}</p>
                        <p class="text-xs text-gray-600">Ulasan</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900">Edit profil</h2>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
                    class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="profile-name" class="mb-1 block text-sm font-semibold text-gray-700">Nama</label>
                        <input id="profile-name" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="profile-username" class="mb-1 block text-sm font-semibold text-gray-700">Username</label>
                        <input id="profile-username" name="username" value="{{ old('username', $user->username) }}"
                            required class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('username')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="profile-email" class="mb-1 block text-sm font-semibold text-gray-700">Email</label>
                        <input id="profile-email" type="email" name="email" value="{{ old('email', $user->email) }}"
                            required class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="profile-avatar" class="mb-1 block text-sm font-semibold text-gray-700">Avatar</label>
                        <input id="profile-avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm">
                        <p class="mt-1 text-xs text-gray-500">JPG, PNG, atau WEBP; ukuran maksimal 2 MB.</p>
                        @error('avatar')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                        Simpan Profil
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900">Ubah password</h2>
                <form action="{{ route('profile.password') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="current-password" class="mb-1 block text-sm font-semibold text-gray-700">Password saat ini</label>
                        <input id="current-password" type="password" name="current_password" required autocomplete="current-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="new-password" class="mb-1 block text-sm font-semibold text-gray-700">Password baru</label>
                        <input id="new-password" type="password" name="password" required minlength="8" autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="new-password-confirmation" class="mb-1 block text-sm font-semibold text-gray-700">Konfirmasi password baru</label>
                        <input id="new-password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-green-700 focus:outline-none focus:ring-2 focus:ring-green-700/20">
                    </div>
                    <button type="submit"
                        class="rounded-xl bg-[#4D8B31] px-5 py-3 font-semibold text-white hover:bg-green-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                        Ubah Password
                    </button>
                </form>
            </section>
        </div>

        <section class="space-y-4" aria-labelledby="favorite-menus-heading">
            <div>
                <h2 id="favorite-menus-heading" class="text-2xl font-bold text-gray-900">Menu Favorit</h2>
                <p class="mt-1 text-sm text-gray-600">Menu yang kamu simpan untuk dilihat lagi.</p>
            </div>
            @if ($favorites->isNotEmpty())
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($favorites as $menu)
                        <x-menu-card :menu="$menu" :favorite-menu-ids="[$menu->id]" />
                    @endforeach
                </div>
            @else
                <p class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center text-gray-600">
                    Kamu belum memiliki menu favorit.
                </p>
            @endif
        </section>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="rounded-xl border border-red-200 bg-white px-5 py-3 font-semibold text-red-600 transition hover:bg-red-50">
                Keluar dari akun
            </button>
        </form>
    </main>
@endsection
