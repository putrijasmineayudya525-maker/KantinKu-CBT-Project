@extends('layouts.app')

@section('title', 'Dashboard Admin | KantinKu')

@section('content')

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        @include('layouts.sidebar')

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-8">

            <!-- HEADER -->
            <div class="mb-8">

                <p class="text-gray-500">Dashboard Admin</p>

                <h2 class="text-3xl font-bold text-gray-800 mt-2">
                    Selamat Datang, {{ Auth::user()->name }}!
                </h2>

                <p class="text-gray-500 mt-2">
                    Berikut adalah ringkasan informasi kantin sekolah.
                </p>

            </div>

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

                <!-- TOTAL MENU -->
                <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-md transition hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-gray-600">Total Menu</p>
                            <h3 class="mt-3 text-4xl font-extrabold text-[#4D8B31]">{{ $totalMenu }}</h3>
                        </div>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#f1f6ee] text-[#4D8B31]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 5.5C4 4.7 4.7 4 5.5 4H10c1.1 0 2 .9 2 2v14c-.8-.7-1.8-1-3-1H5.5A1.5 1.5 0 0 1 4 17.5v-12Z" />
                                <path d="M20 5.5c0-.8-.7-1.5-1.5-1.5H14c-1.1 0-2 .9-2 2v14c.8-.7 1.8-1 3-1h3.5a1.5 1.5 0 0 0 1.5-1.5v-12Z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-gray-500">Menu terdaftar</p>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-[#4D8B31]" aria-hidden="true"></span>
                </div>

                <!-- MENU TERSEDIA -->
                <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-md transition hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-gray-600">Menu Tersedia</p>
                            <h3 class="mt-3 text-4xl font-extrabold text-green-600">
                                {{ \App\Models\Menu::where('status', 'Tersedia')->count() }}
                            </h3>
                        </div>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="m8 12 2.5 2.5L16 9" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-gray-500">Menu siap ditampilkan</p>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-green-500" aria-hidden="true"></span>
                </div>

                <!-- TOTAL PENGGUNA -->
                <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-md transition hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-gray-600">Total Siswa</p>
                            <h3 class="mt-3 text-4xl font-extrabold text-blue-600">{{ $totalPengguna }}</h3>
                        </div>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="8" r="3" />
                                <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                                <path d="M16 11a2.5 2.5 0 1 0 0-5m1 8c2.4.5 4 2.4 4 5" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-gray-500">Akun siswa terdaftar</p>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-blue-500" aria-hidden="true"></span>
                </div>

                <!-- STOK MENIPIS -->
                <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-md transition hover:-translate-y-0.5 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-gray-600">Stok Menipis</p>
                            <h3 class="mt-3 text-4xl font-extrabold text-red-600">{{ $stokMenipis }}</h3>
                        </div>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3 2.8 19h18.4L12 3Z" />
                                <path d="M12 9v4m0 3h.01" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-gray-500">Menu dengan stok 5 atau kurang</p>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-red-500" aria-hidden="true"></span>
                </div>

            </div>

            <!-- INFORMASI MENU -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-8">

                <!-- INFORMASI KANTIN -->
                <div class="rounded-2xl border-2 border-[#4D8B31]/30 bg-white p-6 shadow-lg">

                    <h3 class="text-xl font-bold text-gray-800 mb-2">
                        Informasi Kantin
                    </h3>

                    <p class="text-gray-400 text-sm mb-5">
                        Ringkasan menu yang tersedia di kantin sekolah.
                    </p>

                    <div class="space-y-4">

                        <div class="flex justify-between items-center border-b pb-3">
                            <span class="text-gray-600">Total Makanan</span>

                            <span class="font-semibold text-gray-800">
                                {{ \App\Models\Menu::where('kategori', 'Makanan')->count() }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center border-b pb-3">
                            <span class="text-gray-600">Total Minuman</span>

                            <span class="font-semibold text-gray-800">
                                {{ \App\Models\Menu::where('kategori', 'Minuman')->count() }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Menu Habis</span>

                            <span class="font-semibold text-red-500">
                                {{ \App\Models\Menu::where('status', 'Habis')->count() }}
                            </span>
                        </div>

                    </div>

                </div>

                <!-- STOK MENIPIS -->
                <div class="rounded-2xl border-2 border-amber-200 bg-white p-6 shadow-lg">

                    <h3 class="mb-2 flex items-center gap-2 text-xl font-bold text-gray-800">
                        <svg class="h-5 w-5 text-amber-500" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3 2.8 19h18.4L12 3Z" />
                            <path d="M12 9v4m0 3h.01" />
                        </svg>
                        Stok Menipis
                    </h3>

                    <p class="text-gray-400 text-sm mb-5">
                        Daftar menu yang stoknya hampir habis.
                    </p>

                    @forelse ($daftarStokMenipis as $menu)
                        <div class="flex justify-between items-center border-b py-3">

                            <div>
                                <p class="font-semibold text-gray-700">
                                    {{ $menu->nama_menu }}
                                </p>

                                <p class="text-sm text-gray-400">
                                    {{ $menu->kategori }}
                                </p>
                            </div>

                            <span class="text-red-500 font-semibold">
                                {{ $menu->stok }} tersisa
                            </span>

                        </div>

                    @empty

                        <div class="text-center py-10 text-gray-400">
                            Tidak ada stok yang menipis.
                        </div>
                    @endforelse

                </div>

            </div>

        </main>

    </div>
@endsection
